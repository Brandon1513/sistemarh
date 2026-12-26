<?php

namespace App\Mail;

use App\Models\Exportacion;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Aviso de que una exportación terminó (o falló). No lleva el archivo ni una liga directa:
 * la liga lleva a "Mis exportaciones", que pide iniciar sesión.
 */
class ExportacionTerminada extends Mailable
{
    public function __construct(public Exportacion $exportacion)
    {
    }

    public function envelope(): Envelope
    {
        $e = $this->exportacion;

        // El reporte quincenal de empleados lleva su propio asunto
        if ($e->estado === 'lista' && ! empty($e->filtros['corte'])) {
            return new Envelope(subject: 'Reporte quincenal de empleados · corte al '
                . \Illuminate\Support\Carbon::parse($e->filtros['corte'])->locale('es')->isoFormat('D [de] MMMM'));
        }

        return new Envelope(subject: $e->estado === 'lista'
            ? "Tu exportación está lista · {$e->titulo}"
            : "No se pudo generar tu exportación · {$e->titulo}");
    }

    public function content(): Content
    {
        return new Content(view: 'emails.exportacion_terminada', with: [
            'e'   => $this->exportacion,
            'url' => route('exportaciones.index'),
        ]);
    }
}
