<?php

namespace App\Notifications;

use App\Models\Permission;
use App\Support\AsuntoCorreo as A;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Al jefe: un pase de entrada o salida espera su aprobación. */
class PermissionRequested extends Notification
{
    use Queueable;

    protected $permission;

    public function __construct(Permission $permission)
    {
        $this->permission = $permission;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $p = $this->permission;

        return (new MailMessage)
            ->subject(A::armar(
                "Pase de {$p->entry_exit_type} por aprobar",
                A::nombre($p->user?->name),
                A::dia($p->date, (string) $p->entry_exit_time),
            ))
            ->view('emails.permission_requested', [
                'permission' => $p,
                'notifiable' => $notifiable,
            ]);
    }
}
