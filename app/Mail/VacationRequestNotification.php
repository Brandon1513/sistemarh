<?php

namespace App\Mail;

use App\Support\AsuntoCorreo as A;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/** Al jefe: vacaciones por aprobar (o registradas por RH, si son espontáneas). */
class VacationRequestNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $employee;

    public $vacationRequest;

    public function __construct($employee, $vacationRequest)
    {
        $this->employee = $employee;
        $this->vacationRequest = $vacationRequest;
    }

    public function build()
    {
        $v = $this->vacationRequest;
        $dias = $v->dias_solicitados . ' ' . ($v->dias_solicitados == 1 ? 'día' : 'días');

        return $this->subject(A::armar(
                $v->tipo === 'espontanea' ? 'Vacaciones registradas por RH' : 'Vacaciones por aprobar',
                A::nombre($this->employee?->name),
                A::rango($v->fecha_inicio, $v->fecha_fin),
                $dias,
            ))
            ->view('emails.vacationRequestNotification')
            ->with([
                'employee'        => $this->employee,
                'vacationRequest' => $v,
            ]);
    }
}
