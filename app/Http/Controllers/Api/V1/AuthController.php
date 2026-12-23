<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\UsuarioResource;
use App\Models\User;
use App\Models\UserDeviceToken;
use App\Services\AccesoMicrosoft;
use App\Services\AccesoUsuarios;
use App\Services\VerificadorTokenMicrosoft;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Inicio de sesión desde la app con correo o número de empleado.
     * Acepta "usuario" (app nueva) o "email" (app anterior), para que nadie se quede fuera mientras actualizan.
     */
    public function login(Request $request)
    {
        $datos = $request->validate([
            'usuario'     => 'required_without:email|nullable|string|max:255',
            'email'       => 'required_without:usuario|nullable|string|max:255',
            'password'    => 'required|string',
            'dispositivo' => 'nullable|string|max:100',
        ]);

        // El scope global de "activo" hace que los usuarios dados de baja no se encuentren
        $user = AccesoUsuarios::buscar($datos['usuario'] ?? $datos['email']);

        if (! $user || ! Hash::check($datos['password'], $user->password)) {
            $mensaje = 'El correo, el número de empleado o la contraseña no son correctos.';
            throw ValidationException::withMessages(['usuario' => $mensaje, 'email' => $mensaje]);
        }

        return $this->sesionPara($user, $datos['dispositivo'] ?? null);
    }

    /**
     * Inicio de sesión desde la app con una cuenta de Microsoft de Dasavena.
     */
    public function microsoft(Request $request, VerificadorTokenMicrosoft $verificador, AccesoMicrosoft $acceso)
    {
        $datos = $request->validate([
            'id_token'    => 'required|string',
            'dispositivo' => 'nullable|string|max:100',
        ]);

        $correo = $verificador->correoDe($datos['id_token']);
        $user = $acceso->usuarioPara($correo);

        return $this->sesionPara($user, $datos['dispositivo'] ?? null);
    }

    /**
     * Cambio de contraseña desde la app (obligatorio si entró con una temporal).
     */
    public function cambiarPassword(Request $request)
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

        return new UsuarioResource($user->load('departamento', 'supervisor', 'sede'));
    }

    public function logout(Request $request)
    {
        $request->validate([
            'token_push' => 'nullable|string|max:255',
        ]);

        // Si la app manda el token del teléfono, deja de recibir notificaciones de este usuario
        if ($request->filled('token_push')) {
            UserDeviceToken::where('token', $request->input('token_push'))
                ->where('user_id', $request->user()->id)
                ->delete();
        }

        // Borra solo el token de sesión de este teléfono; las demás sesiones siguen activas
        $request->user()->currentAccessToken()->delete();

        return response()->noContent();
    }

    public function me(Request $request)
    {
        return new UsuarioResource($request->user()->load('departamento', 'supervisor', 'sede'));
    }

    /**
     * La misma respuesta para cualquier forma de entrar: el token de la app y los datos del usuario.
     */
    private function sesionPara(User $user, ?string $dispositivo)
    {
        $token = $user->createToken($dispositivo ?? 'app-movil')->plainTextToken;

        return response()->json([
            'token'                 => $token,
            'debe_cambiar_password' => (bool) $user->debe_cambiar_password,
            'user'                  => new UsuarioResource($user->load('departamento', 'supervisor', 'sede')),
        ]);
    }
}
