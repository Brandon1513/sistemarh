<?php

namespace App\Http\Controllers;

use App\Models\Exportacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * "Mis exportaciones": cada quien ve y descarga solo las suyas, con la sesión iniciada.
 */
class ExportacionController extends Controller
{
    public function index(Request $request)
    {
        $exportaciones = Exportacion::where('user_id', $request->user()->id)
            ->latest()
            ->limit(50)
            ->get();

        $enProceso = $exportaciones->whereIn('estado', ['pendiente', 'procesando'])->isNotEmpty();

        return view('exportaciones.index', compact('exportaciones', 'enProceso'));
    }

    public function descargar(Request $request, Exportacion $exportacion)
    {
        // Nadie descarga la exportación de otra persona
        abort_unless((int) $exportacion->user_id === (int) $request->user()->id, 404);

        if ($exportacion->estado !== 'lista' || ! $exportacion->archivo
            || ! Storage::disk('exportaciones')->exists($exportacion->archivo)) {
            return redirect()->route('exportaciones.index')
                ->with('warning', 'Ese archivo ya no está disponible. Vuelve a generar la exportación.');
        }

        return Storage::disk('exportaciones')->download($exportacion->archivo, $exportacion->nombre_archivo);
    }
}
