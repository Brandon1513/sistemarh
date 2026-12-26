<?php

namespace App\Exports;

use App\Exports\Concerns\BrandedExport;
use App\Models\PeriodoVacacion;
use Illuminate\Support\Collection;

/**
 * Libro mayor de solicitudes de vacaciones (solicitudes_vacaciones).
 *
 * "Saldo al solicitar" es lo que quedaba en el periodo cuando se registró la solicitud
 * (dias_pendientes). "Saldo actual del periodo" es lo que tiene hoy ese periodo,
 * ya con las solicitudes que vinieron después.
 */
class VacacionesExport extends BrandedExport
{
    /** dias_disponibles de cada periodo, por "empleado_id|año" */
    private ?Collection $saldos = null;

    protected function reportTitle(): string
    {
        return 'Solicitudes de Vacaciones';
    }

    protected function columns(): array
    {
        return [
            'Folio'                   => ['width' => 13, 'bold' => true, 'value' => fn ($v) => self::folio('VAC', $v->id)],
            'No. empleado'            => ['width' => 12, 'value' => fn ($v) => $v->empleado?->clave_empleado],
            'Empleado'                => ['width' => 30, 'value' => fn ($v) => $v->empleado?->name],
            'Puesto'                  => ['width' => 22, 'value' => fn ($v) => $v->empleado?->puesto_empleado],
            'Departamento'            => ['width' => 20, 'value' => fn ($v) => $v->departamento?->name],
            'Jefe inmediato'          => ['width' => 26, 'value' => fn ($v) => $v->empleado?->supervisor?->name],
            'Periodo'                 => ['width' => 11, 'value' => fn ($v) => $v->periodo_correspondiente],
            'Fecha solicitud'         => ['width' => 13, 'type' => 'date', 'value' => fn ($v) => $v->fecha_solicitud ?? $v->created_at],
            'Días corresponden'       => ['width' => 12, 'type' => 'number', 'value' => fn ($v) => $v->dias_corresponden],
            'Días solicitados'        => ['width' => 12, 'type' => 'number', 'sum' => true, 'value' => fn ($v) => $v->dias_solicitados],
            'Saldo al solicitar'      => ['width' => 12, 'type' => 'number', 'value' => fn ($v) => $v->dias_pendientes],
            'Saldo actual del periodo'=> ['width' => 14, 'type' => 'number', 'value' => fn ($v) => $this->saldoActual($v)],
            'Inicio'                  => ['width' => 12, 'type' => 'date', 'value' => fn ($v) => $v->fecha_inicio],
            'Fin'                     => ['width' => 12, 'type' => 'date', 'value' => fn ($v) => $v->fecha_fin],
            'Reincorporación'         => ['width' => 14, 'type' => 'date', 'value' => fn ($v) => $v->fecha_reincorporacion],
            'Estado'                  => ['width' => 12, 'type' => 'status', 'value' => fn ($v) => $v->estado],
        ];
    }

    private function saldoActual($solicitud): ?int
    {
        $anio = self::anio($solicitud->periodo_correspondiente);
        if (! $anio) {
            return null;
        }

        // Una sola consulta para todo el reporte
        $this->saldos ??= $this->cargarSaldos();

        return $this->saldos->get($solicitud->empleado_id . '|' . $anio);
    }

    private function cargarSaldos(): Collection
    {
        $empleados = $this->records()->pluck('empleado_id')->filter()->unique()->values();

        if ($empleados->isEmpty()) {
            return collect();
        }

        return PeriodoVacacion::whereIn('empleado_id', $empleados)
            ->get(['empleado_id', 'anio', 'dias_disponibles'])
            ->mapWithKeys(fn ($p) => [$p->empleado_id . '|' . (int) $p->anio => (int) $p->dias_disponibles]);
    }

    /** "2025", "2025-2026" o "Periodo 2025" → 2025 */
    private static function anio($periodo): ?int
    {
        return preg_match('/\d{4}/', (string) $periodo, $m) ? (int) $m[0] : null;
    }
}
