<?php

namespace App\Exports;

use App\Exports\Concerns\BrandedExport;
use App\Models\User;

/**
 * Todos los empleados, activos e inactivos. Se manda solo el 1 y el 16 de cada mes
 * a RH y nómina, para que lleven el control de altas y bajas.
 */
class EmpleadosExport extends BrandedExport
{
    protected function reportTitle(): string
    {
        return 'Empleados · Activos e inactivos';
    }

    protected function sheetTitle(): string
    {
        return 'Empleados';
    }

    protected function columns(): array
    {
        return [
            'No. empleado'        => ['width' => 12, 'bold' => true, 'value' => fn (User $u) => $u->clave_empleado],
            'Nombre'              => ['width' => 32, 'value' => fn (User $u) => $u->name],
            'Estado'              => ['width' => 11, 'type' => 'status', 'value' => fn (User $u) => $u->activo ? 'Activo' : 'Inactivo'],
            'Puesto'              => ['width' => 24, 'value' => fn (User $u) => $u->puesto_empleado],
            'Departamento'        => ['width' => 20, 'value' => fn (User $u) => $u->departamento?->name],
            'Sede'                => ['width' => 14, 'value' => fn (User $u) => $u->sede?->nombre ?? $u->sede?->name],
            'Turno'               => ['width' => 11, 'value' => fn (User $u) => User::TURNOS[$u->turno] ?? $u->turno],
            'Jefe directo'        => ['width' => 28, 'value' => fn (User $u) => $u->supervisor?->name],
            'Fecha de ingreso'    => ['width' => 13, 'type' => 'date', 'value' => fn (User $u) => $u->fecha_ingreso],
            'Años en la empresa'  => ['width' => 11, 'type' => 'number', 'value' => fn (User $u) => $u->fecha_ingreso ? $u->aniosEnLaEmpresa(now()) : null],
            'Fecha de nacimiento' => ['width' => 13, 'type' => 'date', 'value' => fn (User $u) => $u->fecha_nacimiento],
            'Correo'              => ['width' => 30, 'value' => fn (User $u) => str_ends_with((string) $u->email, '@' . User::DOMINIO_SIN_CORREO) ? 'Sin correo' : $u->email],
            'Foto oficial'        => ['width' => 10, 'value' => fn (User $u) => $u->foto_oficial ? 'Sí' : 'No'],
            'Alta en la intranet' => ['width' => 13, 'type' => 'date', 'value' => fn (User $u) => $u->created_at],
            'Última modificación' => ['width' => 13, 'type' => 'date', 'value' => fn (User $u) => $u->updated_at],
        ];
    }
}
