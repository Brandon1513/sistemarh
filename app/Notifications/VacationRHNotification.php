<?php

namespace App\Notifications;

use App\Support\AsuntoCorreo as A;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** A RH: el jefe aprobó o rechazó unas vacaciones. */
class VacationRHNotification extends Notification
{
    use Queueable;

    public $vacationRequest;

    public $status;

    public function __construct($vacationRequest, $status)
    {
        $this->vacationRequest = $vacationRequest;
        $this->status = $status;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $v = $this->vacationRequest;

        return (new MailMessage)
            ->subject(A::armar('Vacaciones ' . ($this->status === 'aprobada' ? 'aprobadas' : 'rechazadas'), A::nombre($v->empleado?->name), A::rango($v->fecha_inicio, $v->fecha_fin)))
            ->view('emails.vacation_rh_notification', [
                'vacationRequest' => $v,
                'status'          => $this->status,
            ]);
    }
}
