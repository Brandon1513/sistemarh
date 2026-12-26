<?php

namespace App\Notifications;

use App\Support\AsuntoCorreo as A;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** A Seguridad: un pase aprobado, para dejar pasar al empleado en caseta. */
class NotificacionSeguridadPermiso extends Notification
{
    use Queueable;

    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $d = $this->data;

        return (new MailMessage)
            ->subject(A::armar(
                'Pase de ' . ($d['entry_exit_type'] ?? 'salida') . ' aprobado',
                A::nombre($d['nombre_empleado'] ?? null),
                A::dia($d['date'] ?? null, (string) ($d['entry_exit_time'] ?? '')),
                'Seguridad',
            ))
            ->view('emails.notificacion_seguridad_permiso', [
                'data' => $d,
            ]);
    }
}
