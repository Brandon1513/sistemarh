<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\Celebraciones\GeneradorTarjetas;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Tarjeta de cumpleaños o aniversario hecha a mano por RH, para mandarla por WhatsApp.
 * Usa las mismas plantillas que las automáticas, pero no se guarda ni se publica.
 */
class TarjetaManualController extends Controller
{
    public function __construct(private GeneradorTarjetas $generador)
    {
    }

    public function create()
    {
        $empleados = User::where('incluir_celebraciones', true)
            ->orderBy('name')
            ->get(['id', 'name', 'nombre_tarjeta', 'clave_empleado', 'puesto_empleado', 'fecha_nacimiento', 'fecha_ingreso', 'foto_oficial'])
            ->map(fn (User $u) => [
                'id'         => $u->id,
                'nombre'     => $u->name,
                'tarjeta'    => GeneradorTarjetas::nombreTarjeta($u),
                'definido'   => filled($u->nombre_tarjeta),
                'clave'      => $u->clave_empleado,
                'puesto'     => $u->puesto_empleado,
                'nacimiento' => $u->fecha_nacimiento?->locale('es')->isoFormat('D [de] MMMM'),
                'ingreso'    => $u->fecha_ingreso?->format('d/m/Y'),
                'foto'       => (bool) $u->foto_oficial,
            ]);

        return view('celebraciones.tarjeta', compact('empleados'));
    }

    /** La imagen tal como va a quedar. */
    public function vistaPrevia(Request $request)
    {
        [$png] = $this->armar($request);

        return response($png)
            ->header('Content-Type', 'image/png')
            ->header('Cache-Control', 'no-store');
    }

    /** La misma imagen, como archivo para descargar. */
    public function descargar(Request $request)
    {
        [$png, $nombre] = $this->armar($request, guardar: true);

        return response($png)
            ->header('Content-Type', 'image/png')
            ->header('Content-Disposition', 'attachment; filename="' . $nombre . '"')
            ->header('Cache-Control', 'no-store');
    }

    /** @return array{0: string, 1: string} [png, nombre del archivo] */
    private function armar(Request $request, bool $guardar = false): array
    {
        $datos = $request->validate([
            'tipo'        => 'required|in:cumpleanos,aniversario',
            'empleado_id' => 'required|integer|exists:users,id',
            'fecha'       => 'nullable|date',
            'nombre'      => 'nullable|string|max:60',
            'guardar'     => 'nullable|boolean',
        ], [
            'empleado_id.required' => 'Elige a la persona.',
        ]);

        $persona = User::findOrFail($datos['empleado_id']);
        $nombre = trim((string) ($datos['nombre'] ?? '')) ?: null;

        // Al descargar, si RH corrigió el nombre y marcó "guardar", lo usan también las automáticas
        if ($guardar && $nombre && $request->boolean('guardar') && $nombre !== $persona->nombre_tarjeta) {
            $persona->forceFill(['nombre_tarjeta' => $nombre])->save();
        }

        $slug = Str::slug($nombre ?: GeneradorTarjetas::nombreTarjeta($persona));

        if ($datos['tipo'] === 'cumpleanos') {
            return [$this->generador->cumpleanosPng($persona, $nombre), "cumpleanos-{$slug}.png"];
        }

        if (! $persona->fecha_ingreso) {
            throw ValidationException::withMessages(['empleado_id' => 'Esta persona no tiene fecha de ingreso registrada.']);
        }

        // Sin fecha: su aniversario de este año
        $dia = ! empty($datos['fecha'])
            ? Carbon::parse($datos['fecha'])
            : $persona->fecha_ingreso->copy()->year(now()->year);

        if ($persona->aniosEnLaEmpresa($dia) < 1) {
            throw ValidationException::withMessages(['fecha' => 'A esa fecha todavía no cumple un año en la empresa.']);
        }

        return [$this->generador->aniversarioPng($persona, $dia, $nombre), "aniversario-{$slug}.png"];
    }
}
