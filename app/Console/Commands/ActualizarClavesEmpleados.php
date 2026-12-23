<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\AccesoUsuarios;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;

/**
 * Cambia los números de empleado al formato nuevo de RH (035 → 0035) desde su Excel.
 *
 * Columnas: A = número nuevo, B = nombre ("APELLIDOS NOMBRES"). La primera fila es el encabezado.
 * Busca a cada persona por su número (sin ceros a la izquierda) y además revisa que el nombre se parezca;
 * si no se parece, no toca nada y lo reporta.
 *
 *   php artisan empleados:actualizar-claves storage/app/claves.xlsx            → simula
 *   php artisan empleados:actualizar-claves storage/app/claves.xlsx --aplicar  → guarda
 */
class ActualizarClavesEmpleados extends Command
{
    protected $signature = 'empleados:actualizar-claves {archivo} {--aplicar : Guarda los cambios (sin esto solo simula)}';

    protected $description = 'Actualiza los números de empleado desde el Excel de RH, revisando que el nombre coincida';

    private const PALABRAS_VACIAS = ['de', 'del', 'la', 'las', 'los', 'y', 'da', 'van'];

    public function handle(): int
    {
        $archivo = $this->argument('archivo');

        if (! is_file($archivo)) {
            $this->error("No encuentro el archivo {$archivo}");
            return self::FAILURE;
        }

        $filas = IOFactory::load($archivo)->getActiveSheet()->toArray(null, false, false, false);
        array_shift($filas); // encabezado

        $aplicar = (bool) $this->option('aplicar');
        $resultado = ['cambia' => [], 'igual' => [], 'nombre_distinto' => [], 'no_encontrado' => [], 'invalido' => []];
        $tocados = [];

        $empleados = User::whereNotNull('clave_empleado')->get(['id', 'name', 'clave_empleado']);
        $porClave = $empleados->groupBy(fn ($u) => AccesoUsuarios::normalizarClave($u->clave_empleado));

        foreach ($filas as $i => $fila) {
            $nueva = trim((string) ($fila[0] ?? ''));
            $nombre = trim((string) ($fila[1] ?? ''));
            $renglon = $i + 2;

            if ($nueva === '' && $nombre === '') {
                continue;
            }

            if (! ctype_digit($nueva)) {
                $resultado['invalido'][] = [$renglon, $nueva, $nombre, 'El número no es solo dígitos'];
                continue;
            }

            $candidatos = $porClave->get(AccesoUsuarios::normalizarClave($nueva), collect());

            if ($candidatos->isEmpty()) {
                $resultado['no_encontrado'][] = [$renglon, $nueva, $nombre, 'Nadie activo tiene ese número'];
                continue;
            }

            $user = $candidatos->first(fn ($u) => $this->seParecen($u->name, $nombre));

            if (! $user) {
                $resultado['nombre_distinto'][] = [$renglon, $nueva, $nombre, 'En la intranet ese número es de: ' . $candidatos->pluck('name')->implode(' / ')];
                continue;
            }

            $tocados[] = $user->id;

            if ($user->clave_empleado === $nueva) {
                $resultado['igual'][] = [$renglon, $nueva, $user->name, ''];
                continue;
            }

            $resultado['cambia'][] = [$renglon, $nueva, $user->name, "{$user->clave_empleado} → {$nueva}", $user->id];
        }

        if ($aplicar && $resultado['cambia']) {
            DB::transaction(function () use ($resultado) {
                foreach ($resultado['cambia'] as $c) {
                    User::whereKey($c[4])->update(['clave_empleado' => $c[1]]);
                }
            });
        }

        // Activos con número que no venían en el Excel
        $faltan = $empleados->whereNotIn('id', $tocados)->values();

        $this->info(($aplicar ? 'APLICADO' : 'SIMULACIÓN (no se guardó nada)') . ' · ' . count($filas) . ' filas en el Excel');
        $this->table(['Resultado', 'Empleados'], [
            ['Número actualizado', count($resultado['cambia'])],
            ['Ya tenía el número nuevo', count($resultado['igual'])],
            ['El nombre no coincide (no se tocó)', count($resultado['nombre_distinto'])],
            ['Número que nadie activo tiene', count($resultado['no_encontrado'])],
            ['Número inválido', count($resultado['invalido'])],
            ['Activos con número que no vienen en el Excel', $faltan->count()],
        ]);

        foreach (['nombre_distinto' => 'El nombre no coincide', 'no_encontrado' => 'Número que nadie activo tiene', 'invalido' => 'Inválidos'] as $clave => $titulo) {
            if ($resultado[$clave]) {
                $this->newLine();
                $this->warn($titulo . ':');
                foreach ($resultado[$clave] as [$renglon, $num, $nom, $nota]) {
                    $this->line("  Fila {$renglon} · {$num} · {$nom} — {$nota}");
                }
            }
        }

        if ($faltan->isNotEmpty()) {
            $this->newLine();
            $this->warn('Activos con número que no vienen en el Excel (se quedan como están):');
            foreach ($faltan as $u) {
                $this->line("  {$u->clave_empleado} · {$u->name}");
            }
        }

        $this->guardarReporte($resultado, $faltan, $aplicar);

        return self::SUCCESS;
    }

    /** Compara nombres sin importar el orden (el Excel viene "APELLIDOS NOMBRES"), acentos ni mayúsculas. */
    private function seParecen(string $a, string $b): bool
    {
        $palabras = fn ($t) => collect(preg_split('/\s+/', Str::lower(Str::ascii($t))))
            ->filter(fn ($p) => strlen($p) > 1 && ! in_array($p, self::PALABRAS_VACIAS, true))
            ->unique()->values();

        $pa = $palabras($a);
        $pb = $palabras($b);
        $comunes = $pa->intersect($pb)->count();

        return $comunes >= 2 && $comunes / max(1, min($pa->count(), $pb->count())) >= 0.6;
    }

    private function guardarReporte(array $resultado, $faltan, bool $aplicar): void
    {
        $carpeta = storage_path('app/importaciones');
        File::ensureDirectoryExists($carpeta);
        $ruta = $carpeta . '/claves-' . now()->format('Ymd-His') . ($aplicar ? '' : '-simulacion') . '.csv';

        $h = fopen($ruta, 'w');
        fwrite($h, "\xEF\xBB\xBF");
        fputcsv($h, ['Resultado', 'Fila', 'Número nuevo', 'Nombre', 'Nota']);
        foreach ($resultado as $tipo => $lista) {
            foreach ($lista as $r) {
                fputcsv($h, [$tipo, $r[0], $r[1], $r[2], $r[3]]);
            }
        }
        foreach ($faltan as $u) {
            fputcsv($h, ['no_viene_en_excel', '', $u->clave_empleado, $u->name, '']);
        }
        fclose($h);

        $this->newLine();
        $this->line("Reporte: {$ruta}");
    }
}
