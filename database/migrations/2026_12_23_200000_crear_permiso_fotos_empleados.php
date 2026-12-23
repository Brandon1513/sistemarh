<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

/**
 * Permiso para subir las fotos oficiales de los empleados (lo tiene la persona de Comunicación).
 * Es un permiso y no un rol: si cambia la persona, solo se le pasa a otra.
 */
return new class extends Migration
{
    public function up(): void
    {
        Permission::findOrCreate('fotos_empleados', 'web');
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        Permission::where('name', 'fotos_empleados')->where('guard_name', 'web')->delete();
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
};
