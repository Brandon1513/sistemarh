<?php

namespace App\Console\Commands;

use App\Models\PeriodoVacacion;
use App\Models\User;
use App\Services\PeriodosVacacionesService as Periodos;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

/**
 * Crea el periodo de vacaciones de quien cumple aniversario en la empresa.
 *
 * - Si ya existe (porque RH lo creó a mano), no crea otro. Si estaba inactivo y hoy es
 *   su aniversario, lo activa.
 * - Si el despertador falló algún día, se pone al corriente: revisa los aniversarios
 *   de los últimos días (7 por omisión), aunque hayan sido el año anterior.
 */
class GenerarPeriodosVacaciones extends Command
{
    protected $signature = 'periodos:activar
        {--fecha= : AAAA-MM-DD, para probar como si fuera otro día}
        {--dias-atras=7 : Cuántos días hacia atrás revisa, por si no corrió algún día}
        {--simular : Solo muestra lo que haría, sin guardar nada}';

    protected $description = 'Crea (o activa) el periodo de vacaciones de quien cumple aniversario en la empresa';

    public function handle(): int
    {
        $hoy = $this->option('fecha') ? Carbon::parse($this->option('fecha'))->startOfDay() : today();
        $desde = $hoy->copy()->subDays((int) $this->option('dias-atras'));
        $simular = (bool) $this->option('simular');

        $creados = $activados = $yaExistian = 0;

        // Solo empleados activos (el modelo User oculta a los inactivos)
        foreach (User::whereNotNull('fecha_ingreso')->get() as $empleado) {
            // El aniversario que cae en el rango: el de este año o, a principios de enero, el de diciembre pasado
            $anio = null;
            $aniversario = null;
            foreach ([$hoy->year, $hoy->year - 1] as $candidato) {
                $fecha = Periodos::aniversarioEn($empleado, $candidato);
                if ($fecha && $fecha->betweenIncluded($desde, $hoy)) {
                    [$anio, $aniversario] = [$candidato, $fecha];
                    break;
                }
            }

            if (! $anio || Periodos::antiguedad($empleado, $anio) < 1) {
                continue; // no cumple en este rango, o todavía no cumple su primer año
            }

            $periodo = PeriodoVacacion::where('empleado_id', $empleado->id)->where('anio', $anio)->first();

            if ($periodo) {
                // Ya existía (hecho a mano por RH o en otra vuelta): no se crea otro
                if (! $periodo->activo && $aniversario->isSameDay($hoy)) {
                    $simular ?: $periodo->update(['activo' => true]);
                    $activados++;
                    $this->line("Activado: {$empleado->name} · periodo {$anio}");
                    $simular ?: Log::info('Periodo de vacaciones activado en el aniversario', ['empleado' => $empleado->id, 'anio' => $anio]);
                } else {
                    $yaExistian++;
                }
                continue;
            }

            $dias = Periodos::diasCorresponden(Periodos::antiguedad($empleado, $anio));
            $creado = $simular ? true : Periodos::crearSiNoExiste($empleado, $anio);

            if ($creado) {
                $creados++;
                $this->line("Creado: {$empleado->name} · periodo {$anio} · {$dias} días (aniversario {$aniversario->format('d/m/Y')})");
                $simular ?: Log::info('Periodo de vacaciones creado en el aniversario', ['empleado' => $empleado->id, 'anio' => $anio, 'dias' => $dias]);
            }
        }

        $this->info(($simular ? '[SIMULACIÓN] ' : '') . "Creados: {$creados} · Activados: {$activados} · Ya existían: {$yaExistian}");

        return self::SUCCESS;
    }
}