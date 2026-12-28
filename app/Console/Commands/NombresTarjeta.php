<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;

/**
 * Llena users.nombre_tarjeta ("Laura López") a partir del Excel de nómina, donde los nombres
 * vienen siempre como "APELLIDO APELLIDO NOMBRE(S)". Así se sabe cuál es el nombre y cuál el
 * apellido aunque en la intranet estén capturados al revés.
 *
 *   php artisan empleados:nombres-tarjeta storage/app/nomina.xlsx            (solo muestra)
 *   php artisan empleados:nombres-tarjeta storage/app/nomina.xlsx --guardar
 */
class NombresTarjeta extends Command
{
    protected $signature = 'empleados:nombres-tarjeta
                            {archivo : Excel de nómina con columnas de número de empleado y NOMBRE}
                            {--guardar : Guardar los cambios (sin esto solo muestra)}
                            {--forzar : Reemplazar también los que ya tienen nombre de tarjeta}';

    protected $description = 'Llena el nombre corto de las tarjetas (un nombre y un apellido) desde el Excel de nómina';

    /** Partículas que forman parte del apellido: "De la Cruz", "Del Toro" */
    private const PARTICULAS = ['DE', 'DEL', 'LA', 'LAS', 'LOS', 'Y', 'SAN', 'SANTA', 'MC', 'VAN', 'VON'];

    public function handle(): int
    {
        $ruta = $this->argument('archivo');
        if (! is_file($ruta)) {
            $this->error("No encuentro el archivo {$ruta}");

            return self::FAILURE;
        }

        $filas = IOFactory::load($ruta)->getActiveSheet()->toArray(null, true, true, false);
        [$colClave, $colNombre, $inicio] = $this->columnas($filas);

        if ($colClave === null) {
            $this->error('No encontré las columnas de número de empleado y NOMBRE en el encabezado.');

            return self::FAILURE;
        }

        $usuarios = User::withoutGlobalScope('activo')->whereNotNull('clave_empleado')->get()
            ->groupBy(fn (User $u) => ltrim(trim($u->clave_empleado), '0'));

        $tabla = [];
        $guardados = 0;

        foreach (array_slice($filas, $inicio) as $fila) {
            $clave = ltrim(trim((string) ($fila[$colClave] ?? '')), '0');
            $nomina = Str::squish((string) ($fila[$colNombre] ?? ''));
            if ($clave === '' || $nomina === '') {
                continue;
            }

            $encontrados = $usuarios->get($clave, collect());
            if ($encontrados->count() !== 1) {
                $tabla[] = [$clave, $nomina, '—', $encontrados->isEmpty() ? 'no está en la intranet' : 'clave repetida'];
                continue;
            }

            /** @var User $u */
            $u = $encontrados->first();
            $propuesto = self::desdeNomina($nomina, $u->name);

            if (! $propuesto) {
                $tabla[] = [$clave, $nomina, '—', 'no pude separar nombre y apellido'];
                continue;
            }

            if (filled($u->nombre_tarjeta) && ! $this->option('forzar')) {
                $tabla[] = [$clave, $u->name, $u->nombre_tarjeta, 'ya tenía (se queda)'];
                continue;
            }

            $tabla[] = [$clave, $u->name, $propuesto, $this->option('guardar') ? 'guardado' : 'propuesto'];

            if ($this->option('guardar')) {
                $u->forceFill(['nombre_tarjeta' => $propuesto])->saveQuietly();
                $guardados++;
            }
        }

        $this->table(['Clave', 'Nombre', 'En la tarjeta', 'Resultado'], $tabla);
        $this->info($this->option('guardar')
            ? "{$guardados} nombres guardados."
            : 'Solo se mostró. Agrega --guardar para guardarlos.');

        return self::SUCCESS;
    }

    /** Encuentra en qué columnas vienen la clave y el nombre, y en qué fila empiezan los datos. */
    private function columnas(array $filas): array
    {
        foreach (array_slice($filas, 0, 10, true) as $i => $fila) {
            $clave = $nombre = null;
            foreach ($fila as $c => $valor) {
                $v = Str::upper(Str::ascii(trim((string) $valor)));
                if ($nombre === null && $v === 'NOMBRE') {
                    $nombre = $c;
                } elseif ($clave === null && (str_contains($v, 'NUMERO') || str_contains($v, 'CLAVE') || $v === 'NO. EMPLEADO')) {
                    $clave = $c;
                }
            }
            if ($clave !== null && $nombre !== null) {
                return [$clave, $nombre, $i + 1];
            }
        }

        return [null, null, 0];
    }

    /**
     * "LOPEZ LANDEROS LAURA LORENA" → "Laura Lopez", con los acentos y mayúsculas
     * que tenga el nombre en la intranet si las palabras coinciden ("Laura López").
     */
    public static function desdeNomina(string $nomina, string $nombreIntranet = ''): ?string
    {
        $palabras = explode(' ', Str::upper(Str::squish($nomina)));

        // Apellido paterno (con sus partículas), luego el materno, y lo que sobra son los nombres
        $paterno = self::tomarApellido($palabras);
        self::tomarApellido($palabras);
        $nombres = $palabras;

        if (! $paterno || ! $nombres) {
            return null;
        }

        // Abreviaturas de nómina: "MA DEL REFUGIO" → María, "J. GUADALUPE" → José
        $nombre = match (rtrim($nombres[0], '.')) {
            'MA'    => 'María',
            'J'     => 'José',
            default => $nombres[0],
        };

        return self::comoEnIntranet($nombre, $nombreIntranet) . ' ' . self::comoEnIntranet($paterno, $nombreIntranet);
    }

    private static function tomarApellido(array &$palabras): ?string
    {
        $apellido = [];
        while ($palabras && in_array($palabras[0], self::PARTICULAS, true) && count($palabras) > 1) {
            $apellido[] = array_shift($palabras);
        }
        if ($palabras) {
            $apellido[] = array_shift($palabras);
        }

        return $apellido ? implode(' ', $apellido) : null;
    }

    /** Usa la forma que tiene la palabra en el nombre de la intranet (con acentos); si no, la pone bonita. */
    private static function comoEnIntranet(string $texto, string $nombreIntranet): string
    {
        $buscado = Str::lower(Str::ascii($texto));
        $palabras = explode(' ', Str::squish($nombreIntranet));

        // Para apellidos de varias palabras ("DE LA CRUZ"), se busca la secuencia completa
        $n = count(explode(' ', $texto));
        for ($i = 0; $i + $n <= count($palabras); $i++) {
            $trozo = implode(' ', array_slice($palabras, $i, $n));
            if (Str::lower(Str::ascii($trozo)) === $buscado) {
                return $trozo === Str::upper($trozo) ? mb_convert_case(Str::lower($trozo), MB_CASE_TITLE) : $trozo;
            }
        }

        return mb_convert_case(Str::lower($texto), MB_CASE_TITLE);
    }
}
