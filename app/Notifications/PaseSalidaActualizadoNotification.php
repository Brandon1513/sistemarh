<?php

namespace App\Notifications;

use App\Support\AsuntoCorreo as A;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Al empleado: su pase de entrada o salida fue aprobado o rechazado. */
class PaseSalidaActualizadoNotification extends Notification
{
    use Queueable;

    protected $estado;

    protected $pase;

    /** El pase es opcional para no romper llamadas viejas; con él, el asunto dice fecha y hora. */
    public function __construct($estado, $pase = null)
    {
        $this->estado = $estado;
        $this->pase = $pase;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $tipo = $this->pase?->entry_exit_type ?? 'salida';
        $estado = $this->estado === 'aprobado' ? 'aprobado' : 'rechazado';

        return (new MailMessage)
            ->subject(A::armar(
                "Pase de {$tipo} {$estado}",
                A::nombre($this->pase?->user?->name ?? $notifiable->name ?? null),
                $this->pase ? A::dia($this->pase->date, (string) $this->pase->entry_exit_time) : null,
            ))
            ->view('emails.pase_salida_actualizado', [
                'estado' => $this->estado,
            ]);
    }
}
