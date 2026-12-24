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
        return new Envelope(subject: $this->exportacion->estado === 'lista'
            ? "Tu exportación está lista · {$this->exportacion->titulo}"
            : "No se pudo generar tu exportación · {$this->exportacion->titulo}");
    }

    public function content(): Content
    {
        return new Content(view: 'emails.exportacion_terminada', with: [
            'e'   => $this->exportacion,
            'url' => route('exportaciones.index'),
        ]);
    }
}
