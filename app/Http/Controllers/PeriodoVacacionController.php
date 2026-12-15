<?php

namespace App\Http\Controllers;

use App\Exports\PeriodosVacacionesExport;
use App\Models\PeriodoVacacion;
use App\Models\User;
use App\Services\PeriodosVacacionesService as Periodos;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Log;

class PeriodoVacacionController extends Controller
{
    /**
     * Muestra la lista de periodos de vacaciones.
     */
    public function index(Request $request)
    {
        $query = PeriodoVacacion::with('empleado');

        // Filtro por nombre o clave del empleado
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('empleado', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('clave_empleado', 'like', "%{$search}%");
            });
        }

        // Filtro por año
        if ($request->filled('anio')) {
            $query->where('anio', $request->input('anio'));
        }

        // Filtro por estado activo/inactivo
        if ($request->filled('estado')) {
            $query->where('activo', $request->input('estado'));
        }

        $periodos = $query->orderBy('anio', 'desc')->paginate(10)->withQueryString();

        return view('periodos.index', compact('periodos'));
    }

    /**
     * Formulario para crear un nuevo período.
     */
    public function create()
    {
        $usuarios = User::whereNotNull('fecha_ingreso')->orderBy('name')->get();

        return view('periodos.create', compact('usuarios'));
    }

    /**
     * Guarda los períodos para los empleados seleccionados.
     * A quien ya tenga el periodo de ese año no se le crea otro, y se avisa quiénes fueron.
     */
    public function store(Request $request)
    {
        $request->validate([
            'empleado_id'   => 'required|array|min:1',
            'empleado_id.*' => 'exists:users,id',
            'anio'          => 'required|integer|min:2000|max:2100',
        ]);

        $anio = (int) $request->anio;
        $creados = 0;
        $yaTenian = [];

        foreach (User::whereIn('id', $request->empleado_id)->get() as $empleado) {
            if (Periodos::crearSiNoExiste($empleado, $anio)) {
                $creados++;
            } else {
                $yaTenian[] = $empleado->name;
            }
        }

        $respuesta = redirect()->route('periodos.index');

        if ($creados) {
            $respuesta->with('success', $creados === 1
                ? "Se creó 1 período {$anio}."
                : "Se crearon {$creados} períodos {$anio}.");
        }

        if ($yaTenian) {
            $respuesta->with('warning', "Ya tenían su período {$anio}, así que no se les creó otro: " . implode(', ', $yaTenian) . '.');
        }

        return $respuesta;
    }

    /**
     * Formulario de edición de un período.
     */
    public function edit($id)
    {
        $user    = auth()->user();
        $periodo = PeriodoVacacion::with('empleado')->findOrFail($id);

        if ($periodo->empleado_id !== $user->id && ! $user->hasAnyRole(['administrador', 'recursos_humanos'])) {
            abort(403, 'No tienes permiso para editar esta solicitud.');
        }

        return view('periodos.edit', compact('periodo'));
    }

    /**
     * Actualiza los días disponibles de un período.
     */
    public function update(Request $request, $id)
    {
        $periodo = PeriodoVacacion::findOrFail($id);

        $request->validate([
            'dias_disponibles' => 'required|integer|min:0|max:' . $periodo->dias_corresponden,
        ]);

        $antes = $periodo->dias_disponibles;
        $periodo->dias_disponibles = $request->input('dias_disponibles');
        $periodo->save();

        Log::info('Saldo de periodo editado a mano', [
            'periodo' => $periodo->id,
            'empleado' => $periodo->empleado_id,
            'anio' => $periodo->anio,
            'antes' => $antes,
            'despues' => $periodo->dias_disponibles,
            'por' => auth()->id(),
        ]);

        return redirect()->route('periodos.index')->with('success', 'El período ha sido actualizado correctamente.');
    }

    /**
     * Elimina un período. Solo RH o administración.
     */
    public function destroy($id)
    {
        if (! auth()->user()->hasAnyRole(['administrador', 'recursos_humanos'])) {
            abort(403, 'No tienes permiso para eliminar períodos.');
        }

        $periodo = PeriodoVacacion::findOrFail($id);

        $conSolicitudes = \App\Models\SolicitudVacacion::where('empleado_id', $periodo->empleado_id)
            ->where('periodo_correspondiente', $periodo->anio)
            ->whereIn('estado', ['pendiente', 'aprobado'])
            ->exists();

        if ($conSolicitudes) {
            return redirect()->route('periodos.index')
                ->with('warning', "El período {$periodo->anio} tiene solicitudes de vacaciones, así que no se puede eliminar. Si ya no debe usarse, inactívalo.");
        }

        $periodo->delete();

        return redirect()->route('periodos.index')->with('success', 'Período eliminado exitosamente.');
    }

    /**
     * Calcula los días que corresponden a cada empleado seleccionado (llamado via fetch/AJAX).
     * También avisa si ya tiene el período de ese año.
     */
    public function calculateDays(Request $request)
    {
        $empleadoIds = $request->input('empleado_ids', []);
        $anio        = (int) $request->input('anio');
        $response    = [];

        if (empty($empleadoIds) || ! $anio) {
            return response()->json([]);
        }

        $existentes = PeriodoVacacion::whereIn('empleado_id', $empleadoIds)->where('anio', $anio)->pluck('empleado_id')->flip();

        foreach (User::whereIn('id', $empleadoIds)->whereNotNull('fecha_ingreso')->get() as $empleado) {
            $antiguedad = Periodos::antiguedad($empleado, $anio);
            $dias = Periodos::diasCorresponden($antiguedad);

            $nota = null;
            if ($existentes->has($empleado->id)) {
                $nota = "Ya tiene su período {$anio}: no se creará otro";
            } elseif ($antiguedad < 1) {
                $nota = "Menos de 1 año de antigüedad en {$anio}";
            }

            $response[] = array_filter([
                'empleado'          => $empleado->name,
                'dias_corresponden' => $dias,
                'dias_disponibles'  => $dias,
                'nota'              => $nota,
            ], fn($v) => $v !== null);
        }

        return response()->json($response);
    }

    /**
     * Activa o inactiva un período.
     */
    public function toggleActivo($id)
    {
        $periodo         = PeriodoVacacion::findOrFail($id);
        $periodo->activo = ! $periodo->activo;
        $periodo->save();

        return redirect()->back()->with('success', 'Estado del período actualizado correctamente.');
    }

    /**
     * Exporta a Excel.
     */
    public function export()
    {
        return Excel::download(new PeriodosVacacionesExport, 'periodos-vacaciones.xlsx');
    }
}
