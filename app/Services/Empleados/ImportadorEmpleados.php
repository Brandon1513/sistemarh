<?php

namespace App\Services\Empleados;

use App\Console\Commands\ImportarEmpleadosRh as Rh;
use App\Mail\EmpleadosEsperanFoto;
use App\Models\Department;
use App\Models\ImportacionEmpleados;
use App\Models\Sede;
use App\Models\User;
use App\Services\AccesoUsuarios;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Spatie\Permission\Models\Role;

/**
 * Alta de empleados desde la plantilla de Excel de nómina:
 * genera la plantilla, revisa cada renglón y registra a los que están bien.
 */
class ImportadorEmpleados
{
    /** Encabezado en la plantilla → campo. El orden es el de las columnas. */
    public const COLUMNAS = [
        'Número de empleado'      => 'clave',
        'Nombre(s)'               => 'nombres',
        'Apellido paterno'        => 'paterno',
        'Apellido materno'        => 'materno',
        'Fecha de ingreso'        => 'ingreso',
        'Fecha de nacimiento'     => 'nacimiento',
        'Puesto'                  => 'puesto',
        'Departamento'            => 'departamento',
        'Sede'                    => 'sede',
        'Turno'                   => 'turno',
        'Jefe directo'            => 'jefe',
        'Correo de la empresa'    => 'correo',
        '¿Es jefe?'               => 'es_jefe',
    ];

    /** Encabezados de plantillas anteriores que se siguen aceptando */
    private const ALIAS = [
        'Número del jefe directo' => 'jefe',
    ];

    private const OBLIGATORIAS = ['clave', 'nombres', 'paterno', 'ingreso', 'puesto', 'departamento', 'sede', 'jefe'];

    private const FILAS_PLANTILLA = 500;

    private const DIGITOS_CLAVE = 4;

    // ─── Plantilla ───────────────────────────────────────────────────────────

    public function plantilla(): Spreadsheet
    {
        $libro = new Spreadsheet();
        $libro->getProperties()->setCreator('Intranet Dasavena')->setTitle('Alta de empleados');

        $departamentos = Department::orderBy('name')->pluck('name')->all();
        $sedes = Sede::orderBy('nombre')->pluck('nombre')->all();
        $jefes = $this->jefesActivos()->map(fn ($j) => $this->etiquetaJefe($j))->values()->all();

        // Hoja de listas (oculta): de aquí salen los desplegables
        $listas = $libro->getActiveSheet()->setTitle('Listas');
        $listas->fromArray(array_map(fn ($d) => [$d], ['Departamentos', ...$departamentos]), null, 'A1');
        $listas->fromArray(array_map(fn ($s) => [$s], ['Sedes', ...$sedes]), null, 'B1');
        $listas->fromArray(array_map(fn ($j) => [$j], ['Jefes', ...$jefes]), null, 'C1');
        $listas->setSheetState(Worksheet::SHEETSTATE_HIDDEN);

        // Hoja principal
        $hoja = $libro->createSheet(0)->setTitle('Empleados');
        $encabezados = array_keys(self::COLUMNAS);
        $hoja->fromArray($encabezados, null, 'A1');
        $ultima = $hoja->getHighestColumn();

        $hoja->getStyle("A1:{$ultima}1")->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '6A2C75']],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
        ]);
        $hoja->getRowDimension(1)->setRowHeight(32);
        $hoja->freezePane('A2');

        $anchos = ['A' => 14, 'B' => 22, 'C' => 18, 'D' => 18, 'E' => 14, 'F' => 14, 'G' => 26, 'H' => 24, 'I' => 16, 'J' => 12, 'K' => 38, 'L' => 30, 'M' => 10];
        foreach ($anchos as $col => $ancho) {
            $hoja->getColumnDimension($col)->setWidth($ancho);
        }

        $fin = self::FILAS_PLANTILLA + 1;
        // Números como texto, para que Excel no se coma los ceros de 0042
        $hoja->getStyle("A2:A{$fin}")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
        $hoja->getStyle("E2:F{$fin}")->getNumberFormat()->setFormatCode('dd/mm/yyyy');

        $this->lista($hoja, "H2:H{$fin}", 'Listas!$A$2:$A$' . (count($departamentos) + 1), 'Departamento', 'Elige un departamento de la lista.');
        $this->lista($hoja, "I2:I{$fin}", 'Listas!$B$2:$B$' . (count($sedes) + 1), 'Sede', 'Elige una sede de la lista.');
        $this->lista($hoja, "J2:J{$fin}", '"Diurno,Nocturno"', 'Turno', 'Diurno o Nocturno. Puede quedar vacío.');
        // El jefe se elige de la lista; si es alguien nuevo de este mismo archivo, se escribe su número
        $this->lista($hoja, "K2:K{$fin}", 'Listas!$C$2:$C$' . (count($jefes) + 1), 'Jefe directo',
            'Elige a su jefe de la lista. Si su jefe también es nuevo y viene en este archivo, escribe el número de empleado de ese jefe.',
            DataValidation::STYLE_INFORMATION);
        $this->lista($hoja, "M2:M{$fin}", '"Sí,No"', '¿Es jefe?', 'Sí, si va a aprobar solicitudes de su equipo.');

        // Instrucciones
        $ins = $libro->createSheet(1)->setTitle('Instrucciones');
        $ins->getColumnDimension('A')->setWidth(28);
        $ins->getColumnDimension('B')->setWidth(90);
        $ins->fromArray([
            ['Alta de empleados', ''],
            ['', ''],
            ['Cómo llenarla', 'Un empleado por renglón en la hoja "Empleados". No cambies los encabezados ni el orden de las columnas.'],
            ['', 'Departamento, Sede, Turno y ¿Es jefe? tienen lista desplegable: elige de la lista, no escribas.'],
            ['', 'Al subirla, la intranet revisa cada renglón antes de guardar nada y te dice qué corregir.'],
            ['', ''],
            ['Columna', 'Qué va'],
            ['Número de empleado *', 'El de nómina, con 4 dígitos (ej. 0042). Con él inicia sesión en la app y en la intranet.'],
            ['Nombre(s) *', 'Ej. María del Carmen'],
            ['Apellido paterno *', 'Ej. López'],
            ['Apellido materno', 'Ej. Flores'],
            ['Fecha de ingreso *', 'dd/mm/aaaa. Con ella se calculan sus vacaciones y su aniversario.'],
            ['Fecha de nacimiento', 'dd/mm/aaaa o solo dd/mm. Solo se usa el día y el mes, para su cumpleaños; nunca se muestra el año.'],
            ['Puesto *', 'Ej. Auxiliar de Producción'],
            ['Departamento *', 'De la lista.'],
            ['Sede *', 'De la lista. Define sus días inhábiles.'],
            ['Turno', 'Diurno o Nocturno.'],
            ['Jefe directo *', 'Elígelo de la lista (salen todos los jefes activos). Si su jefe también es nuevo y viene en este mismo archivo, escribe el número de empleado de ese jefe.'],
            ['Correo de la empresa', 'Solo si tiene correo @dasavena.com. Si no tiene, déjalo vacío: entra con su número y recibe los avisos por la app.'],
            ['¿Es jefe?', 'Sí, si va a aprobar vacaciones y permisos de su equipo.'],
            ['', ''],
            ['Después de importar', 'Se descarga un archivo con la contraseña temporal de cada quien. Entrégala en persona; al entrar por primera vez, cada empleado crea la suya.'],
            ['', 'La foto oficial la sube Comunicación después.'],
        ], null, 'A1');
        $ins->getStyle('A1')->getFont()->setBold(true)->setSize(16)->getColor()->setRGB('6A2C75');
        $ins->getStyle('A7:B7')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '6A2C75']],
        ]);
        $ins->getStyle('A3:A23')->getFont()->setBold(true);
        $ins->getStyle('B1:B23')->getAlignment()->setWrapText(true);

        $libro->setActiveSheetIndex(0);

        return $libro;
    }

    private function lista(Worksheet $hoja, string $rango, string $formula, string $titulo, string $ayuda, string $estilo = DataValidation::STYLE_STOP): void
    {
        $v = new DataValidation();
        $v->setType(DataValidation::TYPE_LIST)
            ->setErrorStyle($estilo)
            ->setAllowBlank(true)
            ->setShowDropDown(true)
            ->setShowInputMessage(true)
            ->setShowErrorMessage(true)
            ->setPromptTitle($titulo)
            ->setPrompt($ayuda)
            ->setErrorTitle('Valor no válido')
            ->setError('Elige una opción de la lista.')
            ->setFormula1($formula);

        $hoja->setDataValidation($rango, $v);
    }

    /** Empleados activos con rol de jefe, para la lista desplegable. */
    private function jefesActivos(): Collection
    {
        return User::role('jefe')->orderBy('name')->get(['id', 'name', 'clave_empleado']);
    }

    /** "María López Flores (0042)", o solo el nombre si no tiene número. */
    private function etiquetaJefe(User $jefe): string
    {
        return $jefe->clave_empleado ? "{$jefe->name} ({$jefe->clave_empleado})" : $jefe->name;
    }

    // ─── Leer y revisar ──────────────────────────────────────────────────────

    /**
     * Lee el Excel y regresa los renglones como texto: [['fila' => 2, 'datos' => [...]], ...].
     *
     * @throws \RuntimeException si el archivo no es la plantilla
     */
    public function leer(string $ruta): array
    {
        $libro = IOFactory::load($ruta);
        $hoja = $libro->getSheetByName('Empleados') ?? $libro->getSheet(0);
        $renglones = $hoja->toArray(null, true, false, false);

        $encabezados = array_map(fn ($v) => Rh::normalizar((string) $v), array_shift($renglones) ?? []);
        $mapa = [];
        foreach (self::COLUMNAS + self::ALIAS as $titulo => $campo) {
            if (isset($mapa[$campo])) {
                continue;
            }
            $col = array_search(Rh::normalizar($titulo), $encabezados, true);
            if ($col !== false) {
                $mapa[$campo] = $col;
            }
        }

        if (! isset($mapa['clave'], $mapa['nombres'], $mapa['paterno'])) {
            throw new \RuntimeException('El archivo no tiene los encabezados de la plantilla. Descarga la plantilla y copia ahí los datos.');
        }

        $filas = [];
        foreach ($renglones as $n => $r) {
            $datos = [];
            foreach (self::COLUMNAS as $campo) {
                $v = isset($mapa[$campo]) ? ($r[$mapa[$campo]] ?? null) : null;
                // Fechas de Excel llegan como número de serie; el resto, como texto
                $datos[$campo] = is_float($v) && floor($v) == $v ? (string) (int) $v : trim((string) $v);
            }

            if (collect($datos)->filter(fn ($v) => $v !== '')->isEmpty()) {
                continue; // renglón vacío
            }

            $filas[] = ['fila' => $n + 2, 'datos' => $datos];
        }

        return $filas;
    }

    /**
     * Revisa cada renglón contra la base y contra los demás renglones del archivo.
     * Cada fila queda con 'registro' (lo que se guardaría), 'errores' y 'avisos'.
     */
    public function revisar(array $filas): array
    {
        $departamentos = Department::all()->keyBy(fn ($d) => Rh::normalizar($d->name));
        $sedes = Sede::all()->keyBy(fn ($s) => Rh::normalizar($s->nombre));

        // Claves del archivo, para detectar repetidas y jefes que también son altas nuevas
        $clavesArchivo = collect($filas)->countBy(fn ($f) => AccesoUsuarios::normalizarClave($f['datos']['clave']));
        $correosArchivo = collect($filas)->map(fn ($f) => Str::lower($f['datos']['correo']))->filter()->countBy();
        $nombresActivos = User::query()->pluck('name')->keyBy(fn ($n) => Rh::normalizar($n));

        return array_map(function ($f) use ($departamentos, $sedes, $clavesArchivo, $correosArchivo, $nombresActivos) {
            $d = $f['datos'];
            $errores = [];
            $avisos = [];

            foreach (self::OBLIGATORIAS as $campo) {
                if ($d[$campo] === '') {
                    $errores[] = 'Falta ' . Str::lower(array_search($campo, self::COLUMNAS, true));
                }
            }

            // Número de empleado
            $clave = preg_replace('/\s+/', '', $d['clave']);
            $claveNormal = AccesoUsuarios::normalizarClave($clave);
            if ($clave !== '' && ! ctype_digit($clave)) {
                $errores[] = 'El número de empleado solo puede tener dígitos';
            } elseif ($claveNormal !== '') {
                $clave = str_pad($clave, self::DIGITOS_CLAVE, '0', STR_PAD_LEFT);

                if (($clavesArchivo[$claveNormal] ?? 0) > 1) {
                    $errores[] = "El número {$clave} viene repetido en el archivo";
                }

                $existente = AccesoUsuarios::whereClave(User::withoutGlobalScope('activo'), $claveNormal)->first(['id', 'name', 'activo']);
                if ($existente) {
                    $errores[] = $existente->activo
                        ? "El número {$clave} ya es de {$existente->name}"
                        : "El número {$clave} es de {$existente->name}, que está dado de baja. Si regresó, reactívalo en Empleados en lugar de darlo de alta";
                }
            }

            // Nombre
            $nombre = Rh::titulo(trim("{$d['nombres']} {$d['paterno']} {$d['materno']}"));
            if ($d['nombres'] !== '' && $d['paterno'] !== '') {
                if ($parecido = $nombresActivos->get(Rh::normalizar($nombre))) {
                    $avisos[] = "Ya hay un empleado activo llamado {$parecido}: revisa que no esté duplicado";
                }
            }

            // Fechas
            $ingreso = $d['ingreso'] !== '' ? Rh::fecha($d['ingreso']) : null;
            if ($d['ingreso'] !== '' && ! $ingreso) {
                $errores[] = "No entendí la fecha de ingreso «{$d['ingreso']}» (usa dd/mm/aaaa)";
            } elseif ($ingreso && $ingreso->isAfter(now()->addDays(60))) {
                $errores[] = 'La fecha de ingreso está a más de 60 días en el futuro';
            }

            $nacimiento = $this->nacimiento($d['nacimiento']);
            if ($d['nacimiento'] !== '' && ! $nacimiento) {
                $errores[] = "No entendí la fecha de nacimiento «{$d['nacimiento']}» (usa dd/mm/aaaa o dd/mm)";
            }

            // Catálogos
            $departamento = $d['departamento'] !== '' ? $departamentos->get(Rh::normalizar($d['departamento'])) : null;
            if ($d['departamento'] !== '' && ! $departamento) {
                $errores[] = "No existe el departamento «{$d['departamento']}»: elígelo de la lista";
            }

            $sede = $d['sede'] !== '' ? $sedes->get(Rh::normalizar($d['sede'])) : null;
            if ($d['sede'] !== '' && ! $sede) {
                $errores[] = "No existe la sede «{$d['sede']}»: elígela de la lista";
            }

            $turno = match (Rh::normalizar($d['turno'])) {
                ''         => null,
                'DIURNO'   => 'diurno',
                'NOCTURNO' => 'nocturno',
                default    => false,
            };
            if ($turno === false) {
                $errores[] = "El turno «{$d['turno']}» no es Diurno ni Nocturno";
                $turno = null;
            }

            $esJefe = match (Rh::normalizar($d['es_jefe'])) {
                '', 'NO' => false,
                'SI'     => true,
                default  => null,
            };
            if ($esJefe === null) {
                $errores[] = "En ¿Es jefe? pon Sí o No (venía «{$d['es_jefe']}»)";
                $esJefe = false;
            }

            // Jefe directo: de la lista ("Nombre (0042)"), por número, o una alta de este mismo archivo
            [$jefe, $jefeNormal] = $this->buscarJefe($d['jefe'], $nombresActivos);
            if ($d['jefe'] !== '') {
                if ($jefeNormal !== '' && $jefeNormal === $claveNormal) {
                    $errores[] = 'No puede ser su propio jefe';
                    $jefe = null;
                } elseif (! $jefe && ! ($jefeNormal !== '' && isset($clavesArchivo[$jefeNormal]))) {
                    $errores[] = "No encontré a «{$d['jefe']}» entre los empleados activos ni en este archivo: elígelo de la lista";
                }
            }

            // Correo
            $correo = Str::lower($d['correo']);
            if ($correo !== '') {
                if (! filter_var($correo, FILTER_VALIDATE_EMAIL)) {
                    $errores[] = "El correo «{$d['correo']}» no es válido";
                } elseif (User::withoutGlobalScope('activo')->where('email', $correo)->exists()) {
                    $errores[] = "El correo {$correo} ya lo tiene otra cuenta";
                } elseif (($correosArchivo[$correo] ?? 0) > 1) {
                    $errores[] = "El correo {$correo} viene repetido en el archivo";
                } elseif (! str_ends_with($correo, '@dasavena.com')) {
                    $avisos[] = 'No es un correo @dasavena.com: la intranet no le mandará correos, solo avisos por la app';
                }
            }

            return $f + [
                'registro' => [
                    'clave'           => $clave,
                    'nombre'          => $nombre,
                    'ingreso'         => $ingreso?->toDateString(),
                    'nacimiento'      => $nacimiento?->toDateString(),
                    'puesto'          => $d['puesto'] !== '' ? Rh::titulo($d['puesto']) : null,
                    'departamento_id' => $departamento?->id,
                    'departamento'    => $departamento?->name,
                    'sede_id'         => $sede?->id,
                    'sede'            => $sede?->nombre,
                    'turno'           => $turno,
                    'jefe_id'         => $jefe?->id,
                    'jefe_clave'      => $jefeNormal,
                    'jefe'            => $jefe?->name ?? ($jefeNormal !== '' && isset($clavesArchivo[$jefeNormal]) ? 'Alta de este archivo (' . $d['jefe'] . ')' : null),
                    'correo'          => $correo !== '' ? $correo : null,
                    'es_jefe'         => $esJefe,
                ],
                'errores' => $errores,
                'avisos'  => $avisos,
            ];
        }, $filas);
    }

    /**
     * Encuentra al jefe a partir de lo que venga en la celda:
     * "Nombre (0042)" de la lista, solo el número, o solo el nombre.
     * Regresa [usuario activo o null, número normalizado (para altas de este archivo)].
     */
    private function buscarJefe(string $texto, Collection $nombresActivos): array
    {
        $texto = trim($texto);
        if ($texto === '') {
            return [null, ''];
        }

        if (preg_match('/\((\d+)\)\s*$/', $texto, $m) || preg_match('/^\s*(\d+)\s*$/', $texto, $m)) {
            $clave = AccesoUsuarios::normalizarClave($m[1]);

            return [AccesoUsuarios::whereClave(User::query(), $clave)->first(['id', 'name']), $clave];
        }

        // Solo el nombre (jefes sin número): tiene que ser exacto y único
        $coinciden = User::query()->get(['id', 'name'])
            ->filter(fn ($u) => Rh::normalizar($u->name) === Rh::normalizar($texto));

        return [$coinciden->count() === 1 ? $coinciden->first() : null, ''];
    }

    /** "15/03/1990", "15/03", o el número de fecha de Excel → día y mes con año 2000. */
    private function nacimiento(string $texto): ?\Illuminate\Support\Carbon
    {
        if ($texto === '') {
            return null;
        }

        if (preg_match('/^(\d{1,2})[\/\-](\d{1,2})$/', $texto, $m)) {
            return Rh::nacimiento($m[1], $m[2]);
        }

        $fecha = Rh::fecha($texto);

        return $fecha ? Rh::nacimiento((string) $fecha->day, (string) $fecha->month) : null;
    }

    // ─── Aplicar ─────────────────────────────────────────────────────────────

    /**
     * Vuelve a revisar (pudo cambiar algo desde la vista previa) y registra a los que están bien.
     * Regresa cuántos se registraron.
     */
    public function aplicar(ImportacionEmpleados $importacion, User $por): int
    {
        $filas = $this->revisar(array_map(fn ($f) => ['fila' => $f['fila'], 'datos' => $f['datos']], $importacion->filas));
        $buenas = array_filter($filas, fn ($f) => empty($f['errores']));

        $creados = [];

        DB::transaction(function () use ($buenas, &$creados) {
            $rolEmpleado = Role::where('name', 'empleado')->first();
            $rolJefe = Role::where('name', 'jefe')->first();
            $porClave = [];

            foreach ($buenas as $f) {
                $r = $f['registro'];
                $temporal = AccesoUsuarios::contrasenaTemporal();

                $user = new User();
                $user->forceFill([
                    'name'                  => $r['nombre'],
                    'email'                 => $r['correo'] ?? 'empleado.' . $r['clave'] . '@' . User::DOMINIO_SIN_CORREO,
                    'password'              => Hash::make($temporal),
                    'debe_cambiar_password' => true,
                    'clave_empleado'        => $r['clave'],
                    'fecha_ingreso'         => $r['ingreso'],
                    'fecha_nacimiento'      => $r['nacimiento'],
                    'puesto_empleado'       => $r['puesto'],
                    'departamento_id'       => $r['departamento_id'],
                    'sede_id'               => $r['sede_id'],
                    'turno'                 => $r['turno'],
                    'activo'                => true,
                    'incluir_celebraciones' => true,
                ])->save();

                $roles = array_filter([$rolEmpleado, $r['es_jefe'] ? $rolJefe : null]);
                if ($roles) {
                    $user->syncRoles($roles);
                }

                $porClave[AccesoUsuarios::normalizarClave($r['clave'])] = $user;
                $creados[] = ['user' => $user, 'registro' => $r, 'temporal' => $temporal];
            }

            // Jefes al final: pueden ser altas de este mismo archivo
            foreach ($creados as $c) {
                $jefeId = $c['registro']['jefe_id']
                    ?? ($c['registro']['jefe_clave'] !== '' ? ($porClave[$c['registro']['jefe_clave']] ?? null)?->id : null);
                $c['user']->forceFill(['supervisor_id' => $jefeId])->save();
            }
        });

        $credenciales = $creados ? $this->guardarCredenciales($creados) : null;

        $importacion->forceFill([
            'estado'                  => 'aplicada',
            'filas'                   => $filas,
            'aplicada_en'             => now(),
            'credenciales'            => $credenciales,
            'credenciales_expiran_en' => $credenciales ? now()->addHours(ImportacionEmpleados::HORAS_CREDENCIALES) : null,
            'resumen'                 => [
                'creados' => array_map(fn ($c) => [
                    'id'     => $c['user']->id,
                    'clave'  => $c['registro']['clave'],
                    'nombre' => $c['registro']['nombre'],
                ], $creados),
            ],
        ])->save();

        Log::info('Importación de empleados aplicada', [
            'importacion' => $importacion->id,
            'creados'     => count($creados),
            'por'         => $por->id,
        ]);

        if ($creados) {
            $this->avisarComunicacion($creados, $por);
        }

        return count($creados);
    }

    /** Avisa a quien sube las fotos oficiales que hay empleados nuevos esperándola. Si falla, no detiene nada. */
    private function avisarComunicacion(array $creados, User $por): void
    {
        try {
                        $correos = User::role('fotos_oficiales')->pluck('email')->filter()->unique()->values()->all();
            if (! $correos) {
                return;
            }

            Mail::to($correos)->queue(new EmpleadosEsperanFoto(
                array_map(fn ($c) => ['nombre' => $c['registro']['nombre'], 'clave' => $c['registro']['clave']], $creados),
                $por->name,
                User::where('incluir_celebraciones', true)->whereNull('foto_oficial')->count(),
            ));
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /** Excel con las contraseñas temporales, cifrado en disco (solo se descifra al descargarlo). */
    private function guardarCredenciales(array $creados): string
    {
        $libro = new Spreadsheet();
        $hoja = $libro->getActiveSheet()->setTitle('Contraseñas temporales');

        $hoja->fromArray([
            ['Contraseñas temporales — entrégalas en persona'],
            ['Cada empleado entra a la app Dasavena o a la intranet con su número de empleado y esta contraseña. Al entrar, crea la suya.'],
            [''],
            ['Número de empleado', 'Nombre', 'Contraseña temporal', 'Departamento', 'Sede'],
        ], null, 'A1');

        $n = 5;
        foreach ($creados as $c) {
            $hoja->setCellValueExplicit("A{$n}", $c['registro']['clave'], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $hoja->fromArray([null, $c['registro']['nombre'], $c['temporal'], $c['registro']['departamento'], $c['registro']['sede']], null, "A{$n}");
            $n++;
        }

        $hoja->getStyle('A1')->getFont()->setBold(true)->setSize(14)->getColor()->setRGB('6A2C75');
        $hoja->getStyle('A4:E4')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '6A2C75']],
        ]);
        $hoja->getStyle('C5:C' . ($n - 1))->getFont()->setName('Consolas')->setBold(true)->setSize(12);
        foreach (['A' => 18, 'B' => 36, 'C' => 20, 'D' => 24, 'E' => 16] as $col => $ancho) {
            $hoja->getColumnDimension($col)->setWidth($ancho);
        }

        $temporal = tempnam(sys_get_temp_dir(), 'cred');
        IOFactory::createWriter($libro, 'Xlsx')->save($temporal);
        $contenido = file_get_contents($temporal);
        @unlink($temporal);

        $ruta = 'credenciales/' . Str::uuid() . '.bin';
        Storage::disk('local')->put($ruta, Crypt::encryptString(base64_encode($contenido)));

        return $ruta;
    }

    /** El Excel de contraseñas, ya descifrado, para la descarga. */
    public function leerCredenciales(ImportacionEmpleados $importacion): string
    {
        return base64_decode(Crypt::decryptString(Storage::disk('local')->get($importacion->credenciales)));
    }
}
