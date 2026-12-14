<?php

namespace App\Jobs;

use App\Mail\ExportacionTerminada;
use App\Models\Exportacion;
use App\Services\Exportaciones\TiposExportacion;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use RuntimeException;
use Throwable;
use ZipArchive;

/**
 * Genera cualquier exportación de RH.
 *
 * - Excel: de un jalón (tarda segundos).
 * - ZIP de PDFs: por tandas de ~20 segundos. Cada tanda agrega PDFs al ZIP, guarda hasta dónde
 *   llegó y, si faltan, se vuelve a formar en la cola. Así nunca rebasa el tiempo que el
 *   despertador le da a la cola cada minuto, aunque sean miles de registros.
 */
class GenerarExportacion implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 120;
    public array $backoff = [30, 120];

    /** Cuánto trabaja cada tanda de un ZIP antes de ceder el turno */
    private const SEGUNDOS_POR_TANDA = 20;

    public function __construct(public int $exportacionId)
    {
    }

    public function handle(): void
    {
        $exportacion = Exportacion::find($this->exportacionId);

        if (! $exportacion || in_array($exportacion->estado, ['lista', 'fallida'], true)) {
            return; // ya terminó, o la borraron
        }

        $exportacion->update(['estado' => 'procesando']);
        $tipo = TiposExportacion::de($exportacion->tipo);

        $tipo['formato'] === 'zip'
            ? $this->tandaZip($exportacion, $tipo)
            : $this->excel($exportacion, $tipo);
    }

    // ─── Excel ───────────────────────────────────────────────────────────────

    private function excel(Exportacion $exportacion, array $tipo): void
    {
        $registros = $tipo['consulta']($exportacion->filtros ?? [])->get();
        $subtitulo = TiposExportacion::subtitulo($exportacion->tipo, $exportacion->filtros ?? []);
        $ruta = "{$exportacion->id}/{$exportacion->nombre_archivo}";

        Excel::store(new $tipo['excel']($registros, $subtitulo), $ruta, 'exportaciones');

        $exportacion->update(['total' => $registros->count(), 'procesados' => $registros->count()]);
        $this->terminar($exportacion, $ruta);
    }

    // ─── ZIP de PDFs, por tandas ─────────────────────────────────────────────

    private function tandaZip(Exportacion $exportacion, array $tipo): void
    {
        $consulta = fn () => $tipo['consulta']($exportacion->filtros ?? []);

        if ($exportacion->total === null) {
            $exportacion->update(['total' => $consulta()->count()]);
        }

        $ruta = "{$exportacion->id}/{$exportacion->nombre_archivo}";
        $rutaCompleta = Storage::disk('exportaciones')->path($ruta);
        File::ensureDirectoryExists(dirname($rutaCompleta));

        $zip = new ZipArchive();
        if ($zip->open($rutaCompleta, ZipArchive::CREATE) !== true) {
            throw new RuntimeException('No se pudo crear el archivo ZIP.');
        }

        if ($exportacion->total === 0) {
            $zip->addFromString('LEEME.txt', "No hay registros con los filtros seleccionados.\n");
            $zip->close();
            $this->terminar($exportacion, $ruta);

            return;
        }

        $inicio = microtime(true);
        $ultimoId = (int) $exportacion->ultimo_id;
        $procesados = $exportacion->procesados;
        $faltan = true;

        // De a 50 registros, hasta que se acabe el tiempo de la tanda
        while ($faltan && microtime(true) - $inicio < self::SEGUNDOS_POR_TANDA) {
            $lote = $consulta()->reorder()->orderBy('id')->where('id', '>', $ultimoId)->limit(50)->get();

            if ($lote->isEmpty()) {
                $faltan = false;
                break;
            }

            foreach ($lote as $registro) {
                $pdf = Pdf::loadView($tipo['vista'], [$tipo['variable'] => $registro])->output();
                $nombre = Str::limit(Str::ascii(trim(($tipo['pdf'])($registro))), 80, '') . '.pdf';
                $zip->addFromString(preg_replace('/[\\\\\/:*?"<>|]/', '-', $nombre), $pdf);

                $ultimoId = $registro->id;
                $procesados++;

                if (microtime(true) - $inicio >= self::SEGUNDOS_POR_TANDA) {
                    break;
                }
            }
        }

        $zip->close(); // aquí se escribe en disco lo de esta tanda
        $exportacion->update(['ultimo_id' => $ultimoId, 'procesados' => min($procesados, $exportacion->total)]);

        $quedan = $faltan && $consulta()->where('id', '>', $ultimoId)->exists();

        if ($quedan) {
            self::dispatch($exportacion->id); // la siguiente tanda, en el siguiente turno de la cola
        } else {
            $exportacion->update(['procesados' => $exportacion->total]);
            $this->terminar($exportacion, $ruta);
        }
    }

    // ─── Terminar y avisar ───────────────────────────────────────────────────

    private function terminar(Exportacion $exportacion, string $ruta): void
    {
        $exportacion->update([
            'estado'       => 'lista',
            'archivo'      => $ruta,
            'error'        => null,
            'terminada_en' => now(),
            'expira_en'    => now()->addDays(Exportacion::DIAS_GUARDADO),
        ]);

        $this->avisar($exportacion);
    }

    /** Si después de los reintentos no se pudo, queda como "Falló" con el motivo, y se avisa. */
    public function failed(Throwable $e): void
    {
        $exportacion = Exportacion::find($this->exportacionId);
        if (! $exportacion) {
            return;
        }

        Log::error('Falló una exportación', ['exportacion' => $exportacion->id, 'tipo' => $exportacion->tipo, 'error' => $e->getMessage()]);

        $exportacion->update([
            'estado'    => 'fallida',
            'error'     => Str::limit($e->getMessage(), 500),
            'expira_en' => now()->addDays(Exportacion::DIAS_GUARDADO),
        ]);

        $this->avisar($exportacion);
    }

    /** El correo es solo un aviso: si falla, la exportación sigue disponible en la pantalla. */
    private function avisar(Exportacion $exportacion): void
    {
        try {
            if ($exportacion->user?->email) {
                Mail::to($exportacion->user->email)->send(new ExportacionTerminada($exportacion));
            }
        } catch (Throwable $e) {
            Log::warning('No se pudo avisar por correo de la exportación', ['exportacion' => $exportacion->id, 'error' => $e->getMessage()]);
        }
    }
}
