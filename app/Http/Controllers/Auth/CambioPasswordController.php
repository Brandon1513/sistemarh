<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Pantalla obligatoria para cambiar la contraseña temporal en el primer inicio de sesión.
 */
class CambioPasswordController extends Controller
{
    public function edit(Request $request): View
    {
        return view('auth.cambiar-password', ['obligatorio' => (bool) $request->user()->debe_cambiar_password]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'password.confirmed' => 'Las dos contraseñas no coinciden.',
            'password.min'       => 'La contraseña debe tener al menos 8 caracteres.',
        ]);

        $user = $request->user();

        if (Hash::check($request->input('password'), $user->password)) {
            throw ValidationException::withMessages(['password' => 'La nueva contraseña debe ser distinta a la temporal.']);
        }

        $user->forceFill([
            'password'              => Hash::make($request->input('password')),
            'debe_cambiar_password' => false,
        ])->save();

        return redirect()->route('dashboard')->with('success', 'Listo, tu contraseña quedó actualizada.');
    }
}
