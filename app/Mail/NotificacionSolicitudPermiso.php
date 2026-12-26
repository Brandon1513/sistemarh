<?php

namespace App\Mail;

use App\Models\SolicitudPermiso;
use App\Support\AsuntoCorreo as A;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/** Al jefe: un permiso de ausencia (permiso, comisión o suspensión) espera su aprobación. */
class NotificacionSolicitudPermiso extends Mailable
{
    use Queueable, SerializesModels;

    public $permiso;

    public function __construct(SolicitudPermiso $permiso)
    {
        $this->permiso = $permiso;
    }

    public function build()
    {
        $p = $this->permiso;

        return $this->subject(A::armar(
                ($p->tipo ?: 'Permiso') . ' por aprobar',
                A::nombre($p->empleado?->name),
                A::rango($p->fecha_inicio, $p->fecha_termino),
                $p->tipo_permiso ? mb_strtolower($p->tipo_permiso) : null,
            ))
            ->view('emails.notificacion_solicitud_permiso');
    }
}
