<?php

namespace App\Console\Commands;

use App\Models\ImportacionEmpleados;
use Illuminate\Console\Command;

/**
 * Limpieza de las altas de empleados:
 * - borra los archivos de contraseñas temporales vencidos (48 h);
 * - borra los archivos que se subieron y nunca se confirmaron, o se descartaron (después de 7 días).
 * Los que sí se registraron se quedan, como historial de quién dio de alta a quién.
 */
class LimpiarCredencialesEmpleados extends Command
{
    protected $signature = 'empleados:limpiar-credenciales';

    protected $description = 'Borra contraseñas temporales vencidas y archivos de alta que no se confirmaron';

    public const DIAS_SIN_CONFIRMAR = 7;

    public function handle(): int
    {
        $vencidas = ImportacionEmpleados::whereNotNull('credenciales')
            ->where('credenciales_expiran_en', '<', now())
            ->get();
        $vencidas->each->borrarCredenciales();

        $sinConfirmar = ImportacionEmpleados::whereIn('estado', ['revision', 'cancelada'])
            ->where('created_at', '<', now()->subDays(self::DIAS_SIN_CONFIRMAR))
            ->delete();

        $this->info("Contraseñas borradas: {$vencidas->count()} · Archivos sin confirmar borrados: {$sinConfirmar}");

        return self::SUCCESS;
    }
}
