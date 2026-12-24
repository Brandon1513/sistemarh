<?php

namespace App\Notifications;

use App\Support\AsuntoCorreo as A;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Al empleado: su permiso de ausencia fue aprobado o rechazado. */
class EstadoPermisoActualizadoNotification extends Notification
{
    use Queueable;

    public $estado;

    public $permiso;

    /** El permiso es opcional para no romper llamadas viejas; con él, el asunto dice las fechas. */
    public function __construct($estado, $permiso = null)
    {
        $this->estado = $estado;
        $this->permiso = $permiso;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $tipo = $this->permiso?->tipo ?: 'Permiso';
        $estado = match ($this->estado) {
            'aprobado'  => 'aprobado',
            'rechazado' => 'rechazado',
            default     => 'actualizado',
        };

        return (new MailMessage)
            ->subject(A::armar(
                "{$tipo} {$estado}",
                A::nombre($this->permiso?->empleado?->name ?? $notifiable->name ?? null),
                $this->permiso ? A::rango($this->permiso->fecha_inicio, $this->permiso->fecha_termino) : null,
            ))
            ->view('emails.estado_permiso_actualizado', [
                'estado' => $this->estado,
            ]);
    }

    public function toArray($notifiable)
    {
        return ['estado' => $this->estado];
    }
}
