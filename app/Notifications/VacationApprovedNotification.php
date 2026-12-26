<?php

namespace App\Notifications;

use App\Support\AsuntoCorreo as A;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Al empleado: sus vacaciones fueron aprobadas. */
class VacationApprovedNotification extends Notification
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
            ->subject(A::armar('Vacaciones aprobadas', A::nombre($v->empleado?->name), A::rango($v->fecha_inicio, $v->fecha_fin), $v->dias_solicitados . ' ' . ($v->dias_solicitados == 1 ? 'día' : 'días')))
            ->view('emails.vacation_approved', [
                'vacationRequest' => $v,
            ]);
    }
}
