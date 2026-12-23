<?php

namespace App\Http\Controllers;

use App\Models\ImportacionEmpleados;
use App\Services\Empleados\ImportadorEmpleados;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\IOFactory;

/**
 * Nómina da de alta empleados en bloque: descarga la plantilla, la sube, revisa y confirma.
 */
class ImportacionEmpleadosController extends Controller
{
    public function __construct(private ImportadorEmpleados $importador) {}

    public function index()
    {
        $importaciones = ImportacionEmpleados::with('usuario')->latest()->limit(20)->get();

        return view('importaciones.index', compact('importaciones'));
    }

    public function plantilla()
    {
        $libro = $this->importador->plantilla();

        return response()->streamDownload(
            fn () => IOFactory::createWriter($libro, 'Xlsx')->save('php://output'),
            'plantilla-alta-empleados.xlsx',
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
        );
    }

    /** Sube el Excel y lo revisa, sin guardar a nadie todavía. */
    public function revisar(Request $request)
    {
        $request->validate([
            'archivo' => 'required|file|mimes:xlsx|max:5120',
        ], [
            'archivo.required' => 'Elige el archivo de Excel.',
            'archivo.mimes'    => 'Tiene que ser un archivo de Excel (.xlsx) hecho con la plantilla.',
        ]);

        try {
            $filas = $this->importador->leer($request->file('archivo')->getRealPath());
        } catch (\RuntimeException $e) {
            return back()->withErrors(['archivo' => $e->getMessage()]);
        } catch (\Throwable $e) {
            report($e);
            return back()->withErrors(['archivo' => 'No se pudo leer el archivo. Revisa que sea la plantilla en formato .xlsx.']);
        }

        if (! $filas) {
            return back()->withErrors(['archivo' => 'El archivo no tiene empleados: llena la hoja "Empleados" a partir del renglón 2.']);
        }

        if (count($filas) > 500) {
            return back()->withErrors(['archivo' => 'Son más de 500 renglones. Divide el archivo en partes.']);
        }

        $importacion = ImportacionEmpleados::create([
            'user_id'          => $request->user()->id,
            'archivo_original' => $request->file('archivo')->getClientOriginalName(),
            'estado'           => 'revision',
            'filas'            => $this->importador->revisar($filas),
        ]);

        return redirect()->route('importaciones.show', $importacion);
    }

    public function show(ImportacionEmpleados $importacion)
    {
        $esDueno = (int) $importacion->user_id === (int) auth()->id() || auth()->user()->hasRole('administrador');

        return view('importaciones.show', compact('importacion', 'esDueno'));
    }

    public function aplicar(ImportacionEmpleados $importacion)
    {
        $this->soloDueno($importacion);

        if ($importacion->estado !== 'revision') {
            return redirect()->route('importaciones.show', $importacion)->with('warning', 'Este archivo ya se procesó.');
        }

        // Bloquea el registro para que un doble clic no importe dos veces
        $creados = DB::transaction(function () use ($importacion) {
            $actual = ImportacionEmpleados::whereKey($importacion->id)->lockForUpdate()->first();
            if ($actual->estado !== 'revision') {
                return null;
            }

            return $this->importador->aplicar($actual, auth()->user());
        });

        if ($creados === null) {
            return redirect()->route('importaciones.show', $importacion)->with('warning', 'Este archivo ya se procesó.');
        }

        return redirect()->route('importaciones.show', $importacion)->with('success', $creados === 1
            ? 'Se registró 1 empleado.'
            : "Se registraron {$creados} empleados.");
    }

    public function cancelar(ImportacionEmpleados $importacion)
    {
        $this->soloDueno($importacion);

        if ($importacion->estado === 'revision') {
            $importacion->update(['estado' => 'cancelada']);
        }

        return redirect()->route('importaciones.index')->with('success', 'Se descartó el archivo; no se registró a nadie.');
    }

    /** Las contraseñas temporales: solo quien importó (o un administrador), mientras no expiren. */
    public function credenciales(ImportacionEmpleados $importacion)
    {
        $this->soloDueno($importacion);

        if (! $importacion->tieneCredenciales() || $importacion->credenciales_expiran_en?->isPast()) {
            return redirect()->route('importaciones.show', $importacion)
                ->with('warning', 'El archivo de contraseñas ya no está disponible. Si alguien no la recibió, usa "Restablecer contraseña" en su ficha.');
        }

        Log::info('Descarga de contraseñas temporales', ['importacion' => $importacion->id, 'por' => auth()->id()]);

        $contenido = $this->importador->leerCredenciales($importacion);

        return response()->streamDownload(
            fn () => print($contenido),
            'contrasenas-temporales-' . $importacion->aplicada_en->format('Ymd-Hi') . '.xlsx',
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
        );
    }

    public function borrarCredenciales(ImportacionEmpleados $importacion)
    {
        $this->soloDueno($importacion);
        $importacion->borrarCredenciales();

        return redirect()->route('importaciones.show', $importacion)->with('success', 'Se borró el archivo de contraseñas.');
    }

    private function soloDueno(ImportacionEmpleados $importacion): void
    {
        if ((int) $importacion->user_id !== (int) auth()->id() && ! auth()->user()->hasRole('administrador')) {
            abort(403, 'Solo quien subió el archivo puede hacer esto.');
        }
    }
}
