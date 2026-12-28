<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * En producción, la tabla `permissions` es la vieja de pases (antes de employee_permissions):
 * sin guard_name y vacía. Spatie espera su propia tabla `permissions`, así que la rehacemos
 * con la estructura de Spatie, para poder usar permisos además de roles.
 *
 * Solo actúa si la tabla NO tiene guard_name y está vacía. En local (donde ya es la de Spatie)
 * no hace nada.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('permissions')) {
            $this->crear();

            return;
        }

        if (Schema::hasColumn('permissions', 'guard_name')) {
            return; // ya es la de Spatie
        }

        if (DB::table('permissions')->count() > 0) {
            throw new RuntimeException('La tabla permissions vieja tiene registros; revísala antes de borrarla.');
        }

        // role_has_permissions y model_has_permissions apuntan a esta tabla (y también están vacías)
        Schema::disableForeignKeyConstraints();
        Schema::drop('permissions');
        $this->crear();
        Schema::enableForeignKeyConstraints();

        app()['cache']->forget(config('permission.cache.key'));
    }

    public function down(): void
    {
        // No se regresa la tabla vieja: estaba vacía y nada la usa.
    }

    private function crear(): void
    {
        Schema::create('permissions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('guard_name');
            $table->timestamps();
            $table->unique(['name', 'guard_name']);
        });
    }
};
