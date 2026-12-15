<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Si todavía hay duplicados, se detiene con un mensaje claro (hay que limpiarlos antes)
        $duplicados = DB::table('periodos_vacaciones')
            ->select('empleado_id', 'anio', DB::raw('count(*) as n'))
            ->groupBy('empleado_id', 'anio')
            ->having('n', '>', 1)
            ->get();

        if ($duplicados->isNotEmpty()) {
            throw new RuntimeException(
                'Hay periodos duplicados (empleado-año): '
                . $duplicados->map(fn ($d) => "{$d->empleado_id}-{$d->anio}")->implode(', ')
                . '. Límpialos antes de correr esta migración.'
            );
        }

        // Candado: un solo periodo por empleado y año, se cree a mano o automático
        Schema::table('periodos_vacaciones', function (Blueprint $table) {
            $table->unique(['empleado_id', 'anio'], 'periodos_vacaciones_empleado_anio_unique');
        });
    }

    public function down(): void
    {
        Schema::table('periodos_vacaciones', function (Blueprint $table) {
            $table->dropUnique('periodos_vacaciones_empleado_anio_unique');
        });
    }
};
