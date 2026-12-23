<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Aviso a Comunicación: nómina dio de alta empleados que necesitan su foto oficial. */
class EmpleadosEsperanFoto extends Mailable
{
    use Queueable, SerializesModels;

    /** @param array<int, array{nombre: string, clave: string}> $empleados */
    public function __construct(public array $empleados, public string $registradoPor, public int $pendientesTotal) {}

    public function envelope(): Envelope
    {
        $n = count($this->empleados);

        return new Envelope(subject: $n === 1
            ? '1 empleado nuevo espera su foto oficial'
            : "{$n} empleados nuevos esperan su foto oficial");
    }

    public function content(): Content
    {
        return new Content(view: 'emails.empleados_esperan_foto');
    }
}
