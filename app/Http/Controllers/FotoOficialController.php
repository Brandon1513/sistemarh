<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Fotos oficiales (las de credencial, para las felicitaciones).
 * Comunicación ve quién no tiene foto y la sube recortada, sin entrar a la ficha de cada quien.
 */
class FotoOficialController extends Controller
{
    /** Tamaño final de la foto (proporción 4:5, la de las tarjetas de felicitación) */
    private const ANCHO = 960;
    private const ALTO = 1200;

    public function index(Request $request)
    {
        $estado = $request->input('estado') === 'con' ? 'con' : 'sin';

        // Solo quienes salen en las celebraciones (los usuarios de prueba y de control no)
        $base = User::query()->where('incluir_celebraciones', true);

        $query = (clone $base)
            ->with('departamento')
            ->when($estado === 'sin', fn ($q) => $q->whereNull('foto_oficial'))
            ->when($estado === 'con', fn ($q) => $q->whereNotNull('foto_oficial'))
            ->when($request->filled('search'), function ($q) use ($request) {
                $buscar = $request->input('search');
                $q->where(fn ($w) => $w->where('name', 'like', "%{$buscar}%")->orWhere('clave_empleado', 'like', "%{$buscar}%"));
            })
            ->when($request->filled('departamento'), fn ($q) => $q->where('departamento_id', $request->input('departamento')));

        // Los más recientes primero: así las altas nuevas quedan arriba
        $empleados = $query->orderByDesc('created_at')->orderBy('name')->paginate(24)->withQueryString();

        return view('fotos.index', [
            'empleados'     => $empleados,
            'estado'        => $estado,
            'sinFoto'       => (clone $base)->whereNull('foto_oficial')->count(),
            'conFoto'       => (clone $base)->whereNotNull('foto_oficial')->count(),
            'departamentos' => Department::orderBy('name')->get(),
        ]);
    }

    /** Recibe la foto ya recortada en el navegador; aquí se endereza, se ajusta al tamaño final y se guarda. */
    public function guardar(Request $request, $id)
    {
        $request->validate([
            'foto' => 'required|image|mimes:jpeg,png,jpg,webp|max:10240',
        ], [
            'foto.image' => 'El archivo no es una imagen.',
            'foto.max'   => 'La imagen pesa más de 10 MB.',
        ]);

        $user = User::withoutGlobalScope('activo')->findOrFail($id);

        $ruta = $this->procesar($request->file('foto')->getRealPath(), $user);

        if (! $ruta) {
            return response()->json(['message' => 'No se pudo leer la imagen. Prueba con otra en JPG o PNG.'], 422);
        }

        $anterior = $user->foto_oficial;
        $user->forceFill(['foto_oficial' => $ruta])->save();

        if ($anterior && $anterior !== $ruta) {
            Storage::disk('public')->delete($anterior);
        }

        Log::info('Foto oficial actualizada', ['empleado' => $user->id, 'por' => auth()->id()]);

        return response()->json([
            'url'     => Storage::disk('public')->url($ruta) . '?v=' . time(),
            'sinFoto' => User::where('incluir_celebraciones', true)->whereNull('foto_oficial')->count(),
        ]);
    }

    public function quitar($id)
    {
        $user = User::withoutGlobalScope('activo')->findOrFail($id);

        if ($user->foto_oficial) {
            Storage::disk('public')->delete($user->foto_oficial);
            $user->forceFill(['foto_oficial' => null])->save();
        }

        return back()->with('success', "Se quitó la foto oficial de {$user->name}.");
    }

    /** Endereza (EXIF), recorta al centro a 4:5 por si acaso y la deja en 960×1200 JPG. */
    private function procesar(string $archivo, User $user): ?string
    {
        $contenido = @file_get_contents($archivo);
        $img = $contenido ? @imagecreatefromstring($contenido) : false;
        if (! $img) {
            return null;
        }

        // Las fotos del celular traen la orientación aparte
        if (function_exists('exif_read_data')) {
            $exif = @exif_read_data($archivo);
            $img = match ((int) ($exif['Orientation'] ?? 1)) {
                3       => imagerotate($img, 180, 0),
                6       => imagerotate($img, -90, 0),
                8       => imagerotate($img, 90, 0),
                default => $img,
            };
        }

        $w = imagesx($img);
        $h = imagesy($img);
        $proporcion = self::ANCHO / self::ALTO;

        // Recorte central a 4:5 (si ya viene recortada, no cambia nada)
        if ($w / $h > $proporcion) {
            $cw = (int) round($h * $proporcion);
            $ch = $h;
        } else {
            $cw = $w;
            $ch = (int) round($w / $proporcion);
        }
        $x = (int) (($w - $cw) / 2);
        $y = (int) (($h - $ch) / 2);

        $final = imagecreatetruecolor(self::ANCHO, self::ALTO);
        imagefill($final, 0, 0, imagecolorallocate($final, 255, 255, 255)); // fondo blanco si venía PNG transparente
        imagecopyresampled($final, $img, 0, 0, $x, $y, self::ANCHO, self::ALTO, $cw, $ch);

        ob_start();
        imagejpeg($final, null, 86);
        $jpg = ob_get_clean();

        imagedestroy($img);
        imagedestroy($final);

        $ruta = 'empleados/fotos/' . ($user->clave_empleado ?: $user->id) . '-' . Str::lower(Str::random(6)) . '.jpg';
        Storage::disk('public')->put($ruta, $jpg);

        return $ruta;
    }
}
