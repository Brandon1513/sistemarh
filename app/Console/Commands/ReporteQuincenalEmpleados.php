<?php

namespace App\Console\Commands;

use App\Jobs\GenerarExportacion;
use App\Models\Exportacion;
use App\Models\User;
use App\Services\Exportaciones\TiposExportacion;
use Illuminate\Console\Command;

/**
 * El 1 y el 16 de cada mes: el Excel de todos los empleados (activos e inactivos) para nómina
 * y la gerencia de RH (config/reportes.php y REPORTE_EMPLEADOS_EXTRA en el .env).
 * Cada quien recibe un correo con la liga a «Mis exportaciones»; el archivo no va adjunto.
 */
class ReporteQuincenalEmpleados extends Command
{
    protected $signature = 'empleados:reporte-quincenal
                            {--para= : Solo a este correo (para probar)}';

    protected $description = 'Genera el Excel de todos los empleados para RH y nómina y les avisa por correo';

    private const TIPO = 'empleados_todos';

    public function handle(): int
    {
        $destinatarios = $this->option('para')
            ? User::where('email', $this->option('para'))->get()
            : User::role(config('reportes.empleados_quincenal.roles'))->get()
                ->merge(User::whereIn('email', config('reportes.empleados_quincenal.extra'))->get());

        $destinatarios = $destinatarios
            ->reject(fn (User $u) => str_ends_with((string) $u->email, '@' . User::DOMINIO_SIN_CORREO))
            ->unique('id');

        if ($destinatarios->isEmpty()) {
            $this->warn('No hay a quién mandarle el reporte.');

            return self::SUCCESS;
        }

        $definicion = TiposExportacion::de(self::TIPO);
        $hoy = now()->toDateString();

        foreach ($destinatarios as $usuario) {
            // Si el despertador corre dos veces el mismo día, no se duplica
            $yaTiene = Exportacion::where('user_id', $usuario->id)
                ->where('tipo', self::TIPO)
                ->whereDate('created_at', $hoy)
                ->exists();

            if ($yaTiene && ! $this->option('para')) {
                $this->line("— Ya lo tenía hoy: {$usuario->name}");
                continue;
            }

            $exportacion = Exportacion::create([
                'user_id'        => $usuario->id,
                'tipo'           => self::TIPO,
                'filtros'        => ['corte' => $hoy],
                'estado'         => 'pendiente',
                'nombre_archivo' => $definicion['archivo'] . '_' . now()->format('Y-m-d') . '.xlsx',
            ]);

            GenerarExportacion::dispatch($exportacion->id);
            $this->line("Encolado para {$usuario->name} ({$usuario->email})");
        }

        return self::SUCCESS;
    }
}
