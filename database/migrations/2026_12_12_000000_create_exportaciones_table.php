<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Cada exportación que pide alguien de RH: su estado, su avance y su archivo (privado)
        Schema::create('exportaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('tipo', 40);                       // pases_libro, ausencias_zip, ...
            $table->json('filtros')->nullable();              // search, start_date, end_date
            $table->string('estado', 20)->default('pendiente')->index(); // pendiente | procesando | lista | fallida
            $table->unsignedInteger('total')->nullable();     // registros a exportar
            $table->unsignedInteger('procesados')->default(0);
            $table->unsignedBigInteger('ultimo_id')->nullable(); // los ZIP van por partes: hasta dónde llevan
            $table->string('nombre_archivo');
            $table->string('archivo')->nullable();            // ruta en el disco privado "exportaciones"
            $table->text('error')->nullable();
            $table->timestamp('terminada_en')->nullable();
            $table->timestamp('expira_en')->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exportaciones');
    }
};
