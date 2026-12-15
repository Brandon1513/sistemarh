<?php

namespace App\Console\Commands;

use App\Models\PeriodoVacacion;
use App\Models\SolicitudVacacion;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

/**
 * Compara el saldo de cada periodo con lo que suman sus solicitudes (pendientes y aprobadas)
 * y deja un CSV para que RH decida caso por caso.
 *
 * Saldo según solicitudes = días que corresponden − días de solicitudes pendientes y aprobadas.
 *
 *   php artisan vacaciones:conciliar                          → solo genera el CSV
 *   php artisan vacaciones:conciliar --corregir=12,45         → muestra qué cambiaría en esos periodos
 *   php artisan vacaciones:conciliar --corregir=12,45 --aplicar → lo guarda
 */
class ConciliarVacaciones extends Command
{
    protected $signature = 'vacaciones:conciliar
        {--corregir= : IDs de periodo separados por coma, para dejar su saldo como dicen sus solicitudes}
        {--aplicar : Guarda la corrección (sin esto solo la muestra)}';

    protected $description = 'Compara el saldo de cada periodo con sus solicitudes y genera un CSV para RH';

    public const CATEGORIAS = [
        'sobregiro'         => 'Pidió más días de los que le corresponden',
        'no_descontado'     => 'Tiene más días de los que debería (no se descontaron)',
        'descontado_de_mas' => 'Tiene menos días de los que debería',
        'cero_sin_registro' => 'En cero sin solicitudes en el sistema (¿vacaciones en papel o antes de la intranet?)',
    ];

    public function handle(): int
    {
        // Días usados por empleado y periodo, según las solicitudes vivas
        $usados = SolicitudVacacion::query()
            ->whereIn('estado', ['pendiente', 'aprobado'])
            ->groupBy('empleado_id', 'periodo_correspondiente')
            ->select(
                'empleado_id',
                'periodo_correspondiente',
                DB::raw('SUM(dias_solicitados) AS dias'),
                DB::raw('COUNT(*) AS solicitudes'),
                DB::raw("SUM(CASE WHEN tipo = 'espontanea' THEN 1 ELSE 0 END) AS espontaneas"),
                DB::raw('GROUP_CONCAT(id ORDER BY fecha_inicio) AS ids')
            )
            ->get()
            ->keyBy(fn ($u) => $u->empleado_id . '-' . (int) $u->periodo_correspondiente);

        $periodos = PeriodoVacacion::with(['empleado' => fn ($q) => $q->withoutGlobalScope('activo')])
            ->orderBy('empleado_id')->orderBy('anio')
            ->get();

        $filas = [];

        foreach ($periodos as $p) {
            $u = $usados->get($p->empleado_id . '-' . (int) $p->anio);
            $usado = (int) ($u->dias ?? 0);
            $corresponden = (int) $p->dias_corresponden;
            $disponibles = (int) $p->dias_disponibles;
            $esperado = $corresponden - $usado;
            $diferencia = $disponibles - $esperado;

            $categoria = match (true) {
                $esperado < 0                                           => 'sobregiro',
                $diferencia > 0                                         => 'no_descontado',
                $diferencia < 0 && $usado === 0 && $disponibles === 0   => 'cero_sin_registro',
                $diferencia < 0                                         => 'descontado_de_mas',
                default                                                 => null,
            };

            if (! $categoria) {
                continue;
            }

            $filas[$p->id] = [
                'id'           => $p->id,
                'clave'        => $p->empleado?->clave_empleado,
                'empleado'     => $p->empleado?->name ?? "Empleado {$p->empleado_id}",
                'estado_emp'   => $p->empleado?->activo ? 'Activo' : 'Baja',
                'anio'         => (int) $p->anio,
                'periodo'      => $p->activo ? 'Activo' : 'Inactivo',
                'corresponden' => $corresponden,
                'solicitudes'  => (int) ($u->solicitudes ?? 0),
                'usado'        => $usado,
                'espontaneas'  => (int) ($u->espontaneas ?? 0),
                'disponibles'  => $disponibles,
                'esperado'     => $esperado,
                'diferencia'   => $diferencia,
                'categoria'    => $categoria,
                'folios'       => collect(explode(',', (string) ($u->ids ?? '')))->filter()
                    ->map(fn ($id) => 'VAC-' . str_pad($id, 6, '0', STR_PAD_LEFT))->implode(' '),
            ];
        }

        $ruta = $this->guardarCsv($filas);

        $this->info('Periodos revisados: ' . $periodos->count() . ' · Con diferencia: ' . count($filas));
        $this->table(
            ['Categoría', 'Periodos', 'Qué significa'],
            collect(self::CATEGORIAS)->map(fn ($texto, $clave) => [
                $clave,
                collect($filas)->where('categoria', $clave)->count(),
                $texto,
            ])->values()->all()
        );
        $this->line("CSV para RH: {$ruta}");

        if ($this->option('corregir')) {
            $this->corregir($filas);
        }

        return self::SUCCESS;
    }

    /**
     * Deja el saldo de los periodos elegidos como dicen sus solicitudes (nunca menos de 0).
     */
    private function corregir(array $filas): void
    {
        $ids = array_filter(array_map('intval', explode(',', (string) $this->option('corregir'))));
        $aplicar = (bool) $this->option('aplicar');

        $this->newLine();
        $this->line($aplicar ? 'Corrigiendo:' : '[SIMULACIÓN] Así quedarían (agrega --aplicar para guardar):');

        foreach ($ids as $id) {
            if (! isset($filas[$id])) {
                $this->warn("  Periodo {$id}: no tiene diferencia o no existe, se deja igual.");
                continue;
            }

            $f = $filas[$id];
            $nuevo = max($f['esperado'], 0);
            $this->line("  Periodo {$id} · {$f['empleado']} · {$f['anio']}: {$f['disponibles']} → {$nuevo}");

            if (! $aplicar) {
                continue;
            }

            // Solo si nadie lo movió desde que se generó el reporte
            $cambiados = PeriodoVacacion::whereKey($id)
                ->where('dias_disponibles', $f['disponibles'])
                ->update(['dias_disponibles' => $nuevo]);

            if ($cambiados) {
                Log::warning('Saldo de periodo corregido por conciliación', [
                    'periodo' => $id, 'anio' => $f['anio'], 'antes' => $f['disponibles'],
                    'despues' => $nuevo, 'categoria' => $f['categoria'],
                ]);
            } else {
                $this->warn("    El saldo cambió mientras tanto; vuelve a correr el reporte.");
            }
        }
    }

    private function guardarCsv(array $filas): string
    {
        $carpeta = storage_path('app/conciliaciones');
        File::ensureDirectoryExists($carpeta);
        $ruta = $carpeta . '/vacaciones-' . now()->format('Ymd-His') . '.csv';

        $h = fopen($ruta, 'w');
        fwrite($h, "\xEF\xBB\xBF"); // para que Excel respete los acentos
        fputcsv($h, [
            'ID periodo', 'No. empleado', 'Empleado', 'Empleado activo', 'Periodo', 'Periodo activo',
            'Días corresponden', 'Solicitudes', 'Días usados', 'Espontáneas', 'Saldo actual',
            'Saldo según solicitudes', 'Diferencia', 'Categoría', 'Qué significa', 'Folios', 'Decisión RH',
        ]);

        foreach ($filas as $f) {
            fputcsv($h, [
                $f['id'], $f['clave'], $f['empleado'], $f['estado_emp'], $f['anio'], $f['periodo'],
                $f['corresponden'], $f['solicitudes'], $f['usado'], $f['espontaneas'], $f['disponibles'],
                $f['esperado'], $f['diferencia'], $f['categoria'], self::CATEGORIAS[$f['categoria']], $f['folios'], '',
            ]);
        }

        fclose($h);

        return $ruta;
    }
}