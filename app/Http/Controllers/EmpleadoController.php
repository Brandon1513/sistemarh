<?php

namespace App\Http\Controllers;

use App\Mail\NewUserCreated;
use App\Models\Department;
use App\Models\Sede;
use App\Models\User;
use App\Rules\ClaveEmpleadoUnica;
use App\Services\AccesoUsuarios;
use Illuminate\Container\Container;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class EmpleadoController extends Controller
{
    /** Roles que nómina (y RH) pueden dar. Un administrador puede dar cualquiera. */
    private const ROLES_NOMINA = ['empleado', 'jefe'];

    private function esAdmin(): bool
    {
        return auth()->user()->hasRole('administrador');
    }

    /** Nombres de los roles que quien está en sesión puede asignar. */
    private function rolesAsignables(): array
    {
        return $this->esAdmin() ? Role::pluck('name')->all() : self::ROLES_NOMINA;
    }

    /** Solo un administrador puede tocar la cuenta de otro administrador. */
    private function protegerAdministrador(User $user): void
    {
        if ($user->hasRole('administrador') && ! $this->esAdmin()) {
            abort(403, 'Solo un administrador puede modificar esta cuenta.');
        }
    }

    private function getCommonData()
    {
        $supervisors = User::whereHas('roles', function ($query) {
            $query->where('name', 'jefe');
        })->orderBy('name')->get();

        $roles = Role::whereIn('name', $this->rolesAsignables())->get();
        $departamentos = Department::orderBy('name')->get();
        $sedes = Sede::orderBy('nombre')->get();

        return compact('supervisors', 'roles', 'departamentos', 'sedes');
    }

    /** Las reglas de los datos de celebraciones, iguales al crear y al editar. */
    private function reglasCelebraciones(): array
    {
        return [
            'fecha_nacimiento'      => 'nullable|date|before:today|after:1930-01-01',
            'nombre_tarjeta'        => 'nullable|string|max:60',
            'turno'                 => ['nullable', Rule::in(array_keys(User::TURNOS))],
            'foto_oficial'          => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'quitar_foto_oficial'   => 'nullable|boolean',
            'incluir_celebraciones' => 'nullable|boolean',
        ];
    }

    /**
     * Guarda la fecha de nacimiento, el turno, la casilla de celebraciones y la foto oficial.
     */
    private function guardarCelebraciones(User $user, Request $request): void
    {
        $user->fecha_nacimiento      = $request->input('fecha_nacimiento') ?: null;
        $user->nombre_tarjeta        = trim((string) $request->input('nombre_tarjeta')) ?: null;
        $user->turno                 = $request->input('turno') ?: null;
        $user->incluir_celebraciones = $request->boolean('incluir_celebraciones');

        // Quitar la foto oficial
        if ($request->boolean('quitar_foto_oficial') && $user->foto_oficial) {
            Storage::disk('public')->delete($user->foto_oficial);
            $user->foto_oficial = null;
        }

        // Reemplazar la foto oficial
        if ($request->hasFile('foto_oficial')) {
            if ($user->foto_oficial) {
                Storage::disk('public')->delete($user->foto_oficial);
            }
            $user->foto_oficial = $request->file('foto_oficial')->store('empleados/fotos', 'public');
        }

        $user->save();
    }

    /** Datos para mostrar una sola vez la contraseña temporal a quien dio de alta o restableció. */
    private function avisoTemporal(User $user, string $temporal): array
    {
        return [
            'nombre'   => $user->name,
            'usuario'  => $user->clave_empleado ?: $user->email,
            'password' => $temporal,
        ];
    }

    public function index(Request $request)
    {
        // Se cargan las relaciones de una vez, en lugar de una consulta por cada fila de la tabla
        $query = User::withoutGlobalScope('activo')->with(['departamento', 'sede', 'roles']);

        // Filtro búsqueda por nombre, correo o número de empleado
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('clave_empleado', 'like', "%{$search}%");
            });
        }

        // Filtro por estado activo/inactivo
        if ($request->filled('estado')) {
            $query->where('activo', $request->input('estado'));
        }

        // Filtro por departamento
        if ($request->filled('departamento')) {
            $query->where('departamento_id', $request->input('departamento'));
        }

        // Filtro por sede
        if ($request->filled('sede')) {
            $query->where('sede_id', $request->input('sede'));
        }

        // Filtro por rol
        if ($request->filled('rol')) {
            $query->role($request->input('rol'));
        }

        $users = $query->orderBy('name')->paginate(10)->withQueryString();

        $data = array_merge($this->getCommonData(), ['users' => $users, 'roles' => Role::all()]);

        return view('empleados.index', $data);
    }

    public function toggle($id)
    {
        // Evitar que el admin inactive su propia cuenta
        if (auth()->id() == $id) {
            return redirect()->route('empleados.index')
                ->with('warning', 'No puedes inactivar tu propia cuenta.');
        }

        $user = User::withoutGlobalScope('activo')->findOrFail($id);
        $this->protegerAdministrador($user);

        // Al reactivar, su número de empleado no puede chocar con el de alguien activo
        if (! $user->activo && $user->clave_empleado) {
            $clave = AccesoUsuarios::normalizarClave($user->clave_empleado);
            $otro = $clave !== '' ? AccesoUsuarios::whereClave(User::query(), $clave)->first(['name']) : null;

            if ($otro) {
                return redirect()->route('empleados.index')
                    ->with('warning', "No se puede reactivar: el número de empleado {$user->clave_empleado} ya lo tiene {$otro->name}. Cámbialo primero en Editar.");
            }
        }

        $user->activo = ! $user->activo;
        $user->save();

        $message = $user->activo ? 'Usuario activado exitosamente.' : 'Usuario inactivado exitosamente.';

        return redirect()->route('empleados.index')->with('success', $message);
    }

    public function create(): View
    {
        return view('empleados.create', $this->getCommonData());
    }

    /**
     * Alta de un empleado. El correo es opcional (sin él entra con su número de empleado)
     * y la contraseña también: si no se escribe, se genera una temporal. En cualquier caso,
     * en su primer inicio de sesión tendrá que cambiarla.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'            => 'required|string|max:255',
            'email'           => 'nullable|string|email|max:255|unique:users',
            'password'        => 'nullable|string|min:8|confirmed',
            'supervisor_id'   => 'required|exists:users,id',
            'clave_empleado'  => ['required_without:email', 'nullable', 'string', 'max:20', new ClaveEmpleadoUnica],
            'fecha_ingreso'   => 'nullable|date',
            'puesto_empleado' => 'nullable|string|max:255',
            'departamento_id' => 'required|exists:departments,id',
            'sede_id'         => 'required|exists:sedes,id',
            'foto_perfil'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'roles'           => 'nullable|array',
            'roles.*'         => Rule::in($this->rolesAsignables()),
        ] + $this->reglasCelebraciones(), [
            'clave_empleado.required_without' => 'Captura el número de empleado o el correo: con alguno de los dos va a iniciar sesión.',
        ]);

        $correo = $request->filled('email')
            ? strtolower(trim($request->email))
            : Str::lower(Str::random(12)) . '@' . User::DOMINIO_SIN_CORREO;

        $password = $request->filled('password') ? $request->password : AccesoUsuarios::contrasenaTemporal();

        $user = User::create([
            'name'            => $request->name,
            'email'           => $correo,
            'password'        => Hash::make($password),
            'clave_empleado'  => $request->clave_empleado ? trim($request->clave_empleado) : null,
            'fecha_ingreso'   => $request->fecha_ingreso,
            'puesto_empleado' => $request->puesto_empleado,
            'supervisor_id'   => $request->supervisor_id,
            'departamento_id' => $request->departamento_id,
            'sede_id'         => $request->sede_id,
        ]);

        // Quien escribió la contraseña no es el empleado: debe cambiarla al entrar
        $user->forceFill(['debe_cambiar_password' => true])->save();

        if ($request->hasFile('foto_perfil')) {
            $user->foto_perfil = $request->file('foto_perfil')->store('fotos_perfil', 'public');
            $user->save();
        }

        $this->guardarCelebraciones($user, $request);

        $roles = Role::whereIn('name', $request->input('roles', ['empleado']))->get();
        $user->syncRoles($roles);
        // Si se registró sin foto oficial, se avisa a Comunicación (como en la importación)
        if (! $user->foto_oficial && $user->incluir_celebraciones) {
            try {
                                $correos = User::role('fotos_oficiales')->pluck('email')->filter()->unique()->values()->all();

                if ($correos) {
                    Mail::to($correos)->queue(new \App\Mail\EmpleadosEsperanFoto(
                        [['nombre' => $user->name, 'clave' => (string) $user->clave_empleado]],
                        auth()->user()->name,
                        User::where('incluir_celebraciones', true)->whereNull('foto_oficial')->count(),
                    ));
                }
            } catch (\Throwable $e) {
                report($e);
            }
        }

        // Solo se avisa por correo si tiene uno real (los personales los filtra el AppServiceProvider)
        if (! str_ends_with($correo, '@' . User::DOMINIO_SIN_CORREO)) {
            Mail::to($correo)->queue(new NewUserCreated($user, $password, $roles));
        }

        return redirect()->route('empleados.index')
            ->with('success', 'Empleado registrado exitosamente.')
            ->with('password_temporal', $this->avisoTemporal($user, $password));
    }

    public function edit($id): View
    {
        // Sin el filtro de activos: también se puede editar a un empleado inactivo
        $user = User::withoutGlobalScope('activo')->findOrFail($id);
        $this->protegerAdministrador($user);
        $data = array_merge(['user' => $user], $this->getCommonData());

        return view('empleados.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $user = User::withoutGlobalScope('activo')->findOrFail($id);
        $this->protegerAdministrador($user);

        $request->validate([
            'name'            => 'required|string|max:255',
            'email'           => 'required|string|email|max:255|unique:users,email,' . $id,
            'supervisor_id'   => 'required|exists:users,id',
            'password'        => 'nullable|string|min:8|confirmed',
            // Solo se revisa contra los activos si este empleado también está activo
            'clave_empleado'  => ['nullable', 'string', 'max:20', ...($user->activo ? [new ClaveEmpleadoUnica((int) $id)] : [])],
            'fecha_ingreso'   => 'nullable|date',
            'puesto_empleado' => 'nullable|string|max:255',
            'departamento_id' => 'required|exists:departments,id',
            'sede_id'         => 'required|exists:sedes,id',
            'roles'           => 'nullable|array',
            'roles.*'         => Rule::in($this->rolesAsignables()),
            'foto_perfil'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ] + $this->reglasCelebraciones());

        $user->name            = $request->name;
        $user->email           = strtolower(trim($request->email));
        $user->supervisor_id   = $request->supervisor_id;
        $user->clave_empleado  = $request->clave_empleado ? trim($request->clave_empleado) : null;
        $user->fecha_ingreso   = $request->fecha_ingreso;
        $user->puesto_empleado = $request->puesto_empleado;
        $user->departamento_id = $request->departamento_id;
        $user->sede_id         = $request->sede_id;

        // Una contraseña que escribe alguien más cuenta como temporal
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
            $user->debe_cambiar_password = true;
        }

        $user->save();

        $this->guardarCelebraciones($user, $request);

        if ($request->hasFile('foto_perfil')) {
            if ($user->foto_perfil && Storage::disk('public')->exists($user->foto_perfil)) {
                Storage::disk('public')->delete($user->foto_perfil);
            }

            $user->foto_perfil = $request->file('foto_perfil')->store('fotos_perfil', 'public');
            $user->save();

            $notificationController = Container::getInstance()->make(NotificationController::class);
            $notificationController->sendNotification(new \Illuminate\Http\Request([
                'userId' => $user->id,
                'title'  => 'Imagen de perfil actualizada',
                'body'   => 'Tu imagen de perfil ha sido actualizada, revisa la app para verla.',
            ]));
        }

        // Solo cambian los roles que quien edita puede dar; los demás (p. ej. administrador) se conservan
        $asignables = $this->rolesAsignables();
        $user->syncRoles(
            $user->roles->pluck('name')
                ->reject(fn($rol) => in_array($rol, $asignables, true))
                ->merge($request->input('roles', []))
                ->unique()->values()->all()
        );

        return redirect()->route('empleados.index')->with('success', 'Usuario actualizado correctamente.');
    }

    /**
     * Genera una contraseña temporal para quien la olvidó (sobre todo quien no tiene correo de la empresa).
     * Se muestra una sola vez; el empleado debe cambiarla al entrar y se cierran sus sesiones en la app.
     */
    public function restablecerPassword($id)
    {
        $user = User::withoutGlobalScope('activo')->findOrFail($id);
        $this->protegerAdministrador($user);

        if (! $user->activo) {
            return back()->with('warning', 'El empleado está dado de baja: actívalo antes de darle una contraseña.');
        }

        $temporal = AccesoUsuarios::restablecer($user);

        Log::info('Contraseña restablecida', ['empleado' => $user->id, 'por' => auth()->id()]);

        return back()->with('password_temporal', $this->avisoTemporal($user, $temporal));
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $this->protegerAdministrador($user);
        $user->activo = false;
        $user->save();

        return redirect()->route('empleados.index')->with('success', 'Empleado inactivo correctamente.');
    }
}
