<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Rol para subir las fotos oficiales (lo tiene la persona de Comunicación, además de su rol de siempre).
 */
return new class extends Migration
{
    public function up(): void
    {
        Role::findOrCreate('fotos_oficiales', 'web');
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        Role::where('name', 'fotos_oficiales')->where('guard_name', 'web')->delete();
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
};