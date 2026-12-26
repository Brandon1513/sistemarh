<?php

namespace App\Http\Controllers;

use App\Models\CarruselImage;
use App\Models\Comunicado;
use Illuminate\Http\Request;

/**
 * Vista pública de Comunicados ("Ver todos").
 *
 * El panel viejo de Noticias (index/create/edit/store/update/destroy/toggle)
 * se retiró: todo se publica desde Comunicados.
 */
class NoticiaController extends Controller
{
    public function publicIndex(Request $request)
    {
        $user = $request->user();

        $noticias = Comunicado::visibles()
            ->paraUsuario($user)
            ->with('imagenes')
            ->paginate(8)
            ->withQueryString();

        // ?ver=ID abre ese comunicado en su ventana al cargar la página.
        // Lo puede abrir quien lo recibe, y también quien puede editarlo o revisarlo
        // (así el panel de Comunicados sirve de vista previa, aunque sea borrador).
        $destacado = null;
        if ($id = $request->integer('ver')) {
            $comunicado = Comunicado::with('imagenes')->find($id);

            if ($comunicado) {
                $loRecibe = Comunicado::visibles()->paraUsuario($user)->whereKey($id)->exists();

                if ($loRecibe || $user->can('update', $comunicado) || $user->can('review', $comunicado)) {
                    $destacado = $comunicado;
                }
            }
        }

        $carruselImages = CarruselImage::all();

        return view('noticias.public', compact('noticias', 'carruselImages', 'destacado'));
    }
}
