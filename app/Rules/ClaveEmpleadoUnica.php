<?php

namespace App\Rules;

use App\Models\User;
use App\Services\AccesoUsuarios;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * El número de empleado no se puede repetir entre empleados activos, porque con él se inicia sesión.
 * Los ceros a la izquierda no cuentan: 0035 choca con 35.
 */
class ClaveEmpleadoUnica implements ValidationRule
{
    public function __construct(private ?int $ignorarId = null) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $clave = AccesoUsuarios::normalizarClave($value);

        if ($clave === '') {
            return;
        }

        if (! ctype_digit($clave)) {
            $fail('El número de empleado solo puede tener dígitos.');
            return;
        }

        // User solo trae activos (scope global), así que una baja con la misma clave no estorba
        $otro = AccesoUsuarios::whereClave(User::query(), $clave)
            ->when($this->ignorarId, fn ($q) => $q->where('id', '!=', $this->ignorarId))
            ->first(['id', 'name']);

        if ($otro) {
            $fail("El número de empleado ya lo tiene {$otro->name}.");
        }
    }
}
