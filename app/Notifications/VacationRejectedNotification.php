<?php

namespace App\Notifications;

use App\Support\AsuntoCorreo as A;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Al empleado: sus vacaciones fueron rechazadas (los días regresan a su saldo). */
class VacationRejectedNotification extends Notification
{
    use Queueable;

    public $vacationRequest;

    public function __construct($vacationRequest)
    {
        $this->vacationRequest = $vacationRequest;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $v = $this->vacationRequest;

        return (new MailMessage)
            ->subject(A::armar('Vacaciones rechazadas', A::nombre($v->empleado?->name), A::rango($v->fecha_inicio, $v->fecha_fin)))
            ->view('emails.vacation_rejected', [
                'vacationRequest' => $v,
            ]);
    }
}
