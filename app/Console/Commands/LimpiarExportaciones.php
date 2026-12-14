<?php

namespace App\Console\Commands;

use App\Models\Exportacion;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class LimpiarExportaciones extends Command
{
    protected $signature = 'exportaciones:limpiar';

    protected $description = 'Borra las exportaciones vencidas y marca como fallidas las que se quedaron atoradas';

    public function handle(): int
    {
        // Las que se quedaron "generando" más de 6 horas (por ejemplo, si el servidor se reinició)
        $atoradas = Exportacion::whereIn('estado', ['pendiente', 'procesando'])
            ->where('updated_at', '<', now()->subHours(6))
            ->update([
                'estado'    => 'fallida',
                'error'     => 'Se quedó sin terminar. Vuelve a generarla.',
                'expira_en' => now()->addDays(Exportacion::DIAS_GUARDADO),
            ]);

        // Las vencidas: se borra su archivo y su registro
        $borradas = 0;
        Exportacion::where('expira_en', '<', now())->each(function (Exportacion $e) use (&$borradas) {
            Storage::disk('exportaciones')->deleteDirectory((string) $e->id);
            $e->delete();
            $borradas++;
        });

        $this->info("Exportaciones vencidas borradas: {$borradas}. Atoradas marcadas como fallidas: {$atoradas}.");

        return self::SUCCESS;
    }
}
