<?php

namespace App\Services\Exportaciones;

use App\Exports\Concerns\BrandedExport;
use App\Exports\EmpleadosExport;
use App\Exports\PermisosExport;
use App\Exports\PermissionsExport;
use App\Exports\VacacionesExport;
use App\Models\Permission;
use App\Models\SolicitudPermiso;
use App\Models\SolicitudVacacion;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use InvalidArgumentException;

/**
 * Qué sabe hacer cada exportación: de dónde salen los registros y cómo se arma el archivo.
 * Para agregar una exportación nueva, basta con agregarla aquí.
 */
class TiposExportacion
{
    public static function de(string $tipo): array
    {
        return match ($tipo) {
            // ── Pases de entrada/salida ──────────────────────────────
            'pases_libro' => [
                'titulo'   => 'Pases de entrada/salida · Libro Mayor',
                'archivo'  => 'pases-libro-mayor',
                'formato'  => 'xlsx',
                'excel'    => PermissionsExport::class,
                'consulta' => fn (array $f) => self::pases($f),
            ],
            'pases_semana' => [
                'titulo'   => 'Pases de entrada/salida · Semana nominal',
                'archivo'  => 'pases-semana-nominal',
                'formato'  => 'xlsx',
                'excel'    => PermissionsExport::class,
                'semana'   => true,
                'consulta' => fn (array $f) => self::pases(self::filtrosSemana()),
            ],
            'pases_zip' => [
                'titulo'   => 'Pases de entrada/salida · PDFs (ZIP)',
                'archivo'  => 'pases-pdf',
                'formato'  => 'zip',
                'vista'    => 'permissions.pdf',
                'variable' => 'permission',
                'pdf'      => fn ($p) => 'PS-' . str_pad($p->id, 6, '0', STR_PAD_LEFT) . ' ' . ($p->user?->name ?? ''),
                'consulta' => fn (array $f) => self::pases($f),
            ],

            // ── Control de ausencias (permisos, comisiones, suspensiones) ─
            'ausencias_libro' => [
                'titulo'   => 'Control de ausencias · Libro Mayor',
                'archivo'  => 'ausencias-libro-mayor',
                'formato'  => 'xlsx',
                'excel'    => PermisosExport::class,
                'consulta' => fn (array $f) => self::ausencias($f),
            ],
            'ausencias_semana' => [
                'titulo'   => 'Control de ausencias · Semana nominal',
                'archivo'  => 'ausencias-semana-nominal',
                'formato'  => 'xlsx',
                'excel'    => PermisosExport::class,
                'semana'   => true,
                'consulta' => fn (array $f) => self::ausencias(self::filtrosSemana()),
            ],
            'ausencias_zip' => [
                'titulo'   => 'Control de ausencias · PDFs (ZIP)',
                'archivo'  => 'ausencias-pdf',
                'formato'  => 'zip',
                'vista'    => 'solicitudes_permisos.pdf',
                'variable' => 'permiso',
                'pdf'      => fn ($p) => 'AU-' . str_pad($p->id, 6, '0', STR_PAD_LEFT) . ' ' . ($p->empleado?->name ?? ''),
                'consulta' => fn (array $f) => self::ausencias($f),
            ],

            // ── Vacaciones ───────────────────────────────────────────
            'vacaciones_libro' => [
                'titulo'   => 'Vacaciones · Libro Mayor',
                'archivo'  => 'vacaciones-libro-mayor',
                'formato'  => 'xlsx',
                'excel'    => VacacionesExport::class,
                'consulta' => fn (array $f) => self::vacaciones($f),
            ],
            'vacaciones_semana' => [
                'titulo'   => 'Vacaciones · Semana nominal',
                'archivo'  => 'vacaciones-semana-nominal',
                'formato'  => 'xlsx',
                'excel'    => VacacionesExport::class,
                'semana'   => true,
                'consulta' => fn (array $f) => self::vacaciones(self::filtrosSemana()),
            ],

            // ── Empleados (reporte quincenal para RH y nómina) ───────
            'empleados_todos' => [
                'titulo'   => 'Empleados · Activos e inactivos',
                'archivo'  => 'empleados-activos-e-inactivos',
                'formato'  => 'xlsx',
                'excel'    => EmpleadosExport::class,
                'consulta' => fn (array $f) => self::empleados(),
            ],

            default => throw new InvalidArgumentException("Tipo de exportación desconocido: {$tipo}"),
        };
    }

    /** El subtítulo del Excel y de la pantalla: qué filtros se usaron. */
    public static function subtitulo(string $tipo, array $filtros): string
    {
        if (! empty($filtros['corte'])) {
            return 'Corte al ' . Carbon::parse($filtros['corte'])->locale('es')->isoFormat('D [de] MMMM [de] YYYY') . ' · activos e inactivos';
        }

        if (! empty(self::de($tipo)['semana'])) {
            $semana = self::filtrosSemana();

            return BrandedExport::weekSubtitle($semana['start_date'], $semana['end_date']);
        }

        return BrandedExport::filtersSubtitle($filtros['search'] ?? null, $filtros['start_date'] ?? null, $filtros['end_date'] ?? null);
    }

    /** Semana nominal actual: de miércoles a martes. */
    public static function filtrosSemana(): array
    {
        $inicio = now()->startOfWeek(Carbon::WEDNESDAY);

        return [
            'start_date' => $inicio->toDateString(),
            'end_date'   => $inicio->copy()->addDays(6)->toDateString(),
        ];
    }

    // ─── Las consultas ───────────────────────────────────────────────────────

    private static function pases(array $f): Builder
    {
        return self::filtrar(
            Permission::with(['user' => fn ($q) => $q->withoutGlobalScope('activo'), 'user.supervisor', 'department', 'approver']),
            $f, 'user', 'date'
        )->orderBy('date')->orderBy('id');
    }

    private static function ausencias(array $f): Builder
    {
        return self::filtrar(
            SolicitudPermiso::with(['empleado' => fn ($q) => $q->withoutGlobalScope('activo'), 'empleado.supervisor', 'departamento']),
            $f, 'empleado', 'fecha_inicio'
        )->orderBy('fecha_inicio')->orderBy('id');
    }

    private static function vacaciones(array $f): Builder
    {
        return self::filtrar(
            SolicitudVacacion::with(['empleado' => fn ($q) => $q->withoutGlobalScope('activo'), 'empleado.supervisor', 'departamento']),
            $f, 'empleado', 'fecha_inicio'
        )->orderBy('fecha_inicio')->orderBy('id');
    }

    /** Todos los empleados, también los dados de baja. Primero los activos. */
    private static function empleados(): Builder
    {
        return User::withoutGlobalScope('activo')
            ->with([
                'supervisor' => fn ($q) => $q->withoutGlobalScope('activo'),
                'departamento',
                'sede',
            ])
            ->orderByDesc('activo')
            ->orderBy('name');
    }

    /**
     * Filtro por nombre del empleado y por fechas (cualquiera de las dos puede ir sola).
     * Incluye a los empleados dados de baja, para que sus solicitudes no salgan sin nombre.
     */
    private static function filtrar(Builder $q, array $f, string $relacionEmpleado, string $columnaFecha): Builder
    {
        if (! empty($f['search'])) {
            $q->whereHas($relacionEmpleado, fn ($u) => $u->withoutGlobalScope('activo')->where('name', 'like', '%' . $f['search'] . '%'));
        }
        if (! empty($f['start_date'])) {
            $q->whereDate($columnaFecha, '>=', Carbon::parse($f['start_date'])->toDateString());
        }
        if (! empty($f['end_date'])) {
            $q->whereDate($columnaFecha, '<=', Carbon::parse($f['end_date'])->toDateString());
        }

        return $q;
    }
}
