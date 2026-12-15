<?php

namespace App\Services;

use App\Models\PeriodoVacacion;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Carbon;

/**
 * Las reglas de los periodos de vacaciones, en un solo lugar:
 * cuántos días tocan, cuándo es el aniversario y cómo se crea un periodo sin duplicarlo.
 */
class PeriodosVacacionesService
{
    /** Días que corresponden por años cumplidos (LFT, vacaciones dignas). */
    public static function diasCorresponden(int $antiguedad): int
    {
        return match (true) {
            $antiguedad <= 0  => 0,
            $antiguedad === 1 => 12,
            $antiguedad === 2 => 14,
            $antiguedad === 3 => 16,
            $antiguedad === 4 => 18,
            $antiguedad === 5 => 20,
            $antiguedad <= 10 => 22,
            $antiguedad <= 15 => 24,
            $antiguedad <= 20 => 26,
            $antiguedad <= 25 => 28,
            $antiguedad <= 30 => 30,
            default           => 32,
        };
    }

    /** Años que cumple ese año (el periodo "2026" es el del aniversario de 2026). */
    public static function antiguedad(User $empleado, int $anio): int
    {
        return $empleado->fecha_ingreso ? $anio - Carbon::parse($empleado->fecha_ingreso)->year : 0;
    }

    /** El aniversario en ese año. Quien entró un 29 de febrero celebra el 28 en los años no bisiestos. */
    public static function aniversarioEn(User $empleado, int $anio): ?Carbon
    {
        if (! $empleado->fecha_ingreso) {
            return null;
        }

        $ingreso = Carbon::parse($empleado->fecha_ingreso);
        $dia = $ingreso->day;

        if ($ingreso->month === 2 && $dia === 29 && ! Carbon::create($anio, 1, 1)->isLeapYear()) {
            $dia = 28;
        }

        return Carbon::create($anio, $ingreso->month, $dia)->startOfDay();
    }

    /**
     * Crea el periodo de ese año, solo si no existe. Regresa null si ya existía
     * (hecho a mano o por el sistema): nunca hay dos periodos del mismo año para la misma persona.
     */
    public static function crearSiNoExiste(User $empleado, int $anio, bool $activo = true): ?PeriodoVacacion
    {
        if (PeriodoVacacion::where('empleado_id', $empleado->id)->where('anio', $anio)->exists()) {
            return null;
        }

        $dias = self::diasCorresponden(self::antiguedad($empleado, $anio));

        try {
            return PeriodoVacacion::create([
                'empleado_id'       => $empleado->id,
                'anio'              => $anio,
                'dias_corresponden' => $dias,
                'dias_disponibles'  => $dias,
                'activo'            => $activo,
            ]);
        } catch (UniqueConstraintViolationException) {
            // Alguien lo creó en el mismo instante: el índice único lo detuvo, y está bien
            return null;
        }
    }
}
