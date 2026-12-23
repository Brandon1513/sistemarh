<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

/**
 * Cómo se entra a la intranet y a la app: con el correo o con el número de empleado.
 * El número se compara sin ceros a la izquierda: 35, 035 y 0035 son el mismo.
 */
class AccesoUsuarios
{
    /** Letras y números que no se confunden al dictarlos o leerlos impresos (sin 0/O, 1/l/I). */
    private const ALFABETO = 'abcdefghjkmnpqrstuvwxyz23456789';

    public static function normalizarClave(?string $clave): string
    {
        return ltrim(trim((string) $clave), '0');
    }

    /** Condición SQL para buscar por clave sin importar los ceros a la izquierda. */
    public static function whereClave($query, string $claveNormalizada)
    {
        return $query->whereRaw("TRIM(LEADING '0' FROM TRIM(clave_empleado)) = ?", [$claveNormalizada]);
    }

    /**
     * El usuario activo que corresponde a lo que escribió: correo si trae @, si no, número de empleado.
     * Si dos activos tuvieran la misma clave, no deja entrar a ninguno (mejor que entrar a la cuenta equivocada).
     */
    public static function buscar(?string $usuario): ?User
    {
        $usuario = trim((string) $usuario);

        if ($usuario === '') {
            return null;
        }

        if (str_contains($usuario, '@')) {
            return User::where('email', strtolower($usuario))->first();
        }

        $clave = self::normalizarClave($usuario);

        if ($clave === '' || ! ctype_digit($clave)) {
            return null;
        }

        $encontrados = self::whereClave(User::query(), $clave)->limit(2)->get();

        return $encontrados->count() === 1 ? $encontrados->first() : null;
    }

    /** Contraseña temporal de 8 caracteres, fácil de dictar. */
    public static function contrasenaTemporal(): string
    {
        $max = strlen(self::ALFABETO) - 1;

        return collect(range(1, 8))->map(fn () => self::ALFABETO[random_int(0, $max)])->implode('');
    }

    /**
     * Le pone una contraseña temporal, lo obliga a cambiarla y cierra sus sesiones en la app.
     * Regresa la temporal para mostrársela una sola vez a quien la restableció.
     */
    public static function restablecer(User $user): string
    {
        $temporal = self::contrasenaTemporal();

        $user->forceFill([
            'password'              => Hash::make($temporal),
            'debe_cambiar_password' => true,
        ])->save();

        $user->tokens()->delete();

        return $temporal;
    }
}
