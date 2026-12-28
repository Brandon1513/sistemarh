<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Un nombre y un apellido para las tarjetas de cumpleaños y aniversario ("Laura López").
 * Hace falta porque en la intranet hay nombres capturados en los dos órdenes
 * ("Laura Lorena López Landeros" y "López Landeros Laura Lorena").
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nombre_tarjeta', 60)->nullable()->after('name');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('nombre_tarjeta');
        });
    }
};
