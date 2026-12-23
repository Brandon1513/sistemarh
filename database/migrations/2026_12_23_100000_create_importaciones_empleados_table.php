<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('importaciones_empleados', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');   // quién subió el archivo
            $table->string('archivo_original');
            $table->string('estado', 20)->default('revision');   // revision | aplicada | cancelada
            $table->json('filas');                                // lo que venía en el Excel y su revisión
            $table->json('resumen')->nullable();                  // al aplicar: a quiénes se registró
            $table->string('credenciales')->nullable();           // archivo cifrado con las contraseñas temporales
            $table->timestamp('credenciales_expiran_en')->nullable();
            $table->timestamp('aplicada_en')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('importaciones_empleados');
    }
};
