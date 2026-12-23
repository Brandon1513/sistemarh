<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Rol de nómina: da de alta, importa y edita empleados y restablece contraseñas.
 * No puede borrar empleados, ni tocar cuentas de administrador, ni dar roles que no sean empleado o jefe.
 */
return new class extends Migration
{
    public function up(): void
    {
        Role::findOrCreate('nomina', 'web');
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        Role::where('name', 'nomina')->where('guard_name', 'web')->delete();
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
};
