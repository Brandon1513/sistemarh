<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewUserCreated extends Mailable
{
    use Queueable, SerializesModels;

    public $user;

    public $password;

    public $roles;

    public function __construct($user, $password, $roles)
    {
        $this->user = $user;
        $this->password = $password;
        $this->roles = $roles;
    }

    public function build()
    {
        return $this->subject('Bienvenido a la intranet de Dasavena · ' . $this->user->name)
            ->view('emails.new_user')
            ->with([
                'user'     => $this->user,
                'password' => $this->password,
                'roles'    => $this->roles,
            ]);
    }
}
