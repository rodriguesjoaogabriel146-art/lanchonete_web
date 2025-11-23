<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendMailResetPassword extends Mailable
{
    use Queueable, SerializesModels;

    public $name;

    public $token;

    public $text;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($name, $token, $text = null)
    {
        $this->name = $name;
        $this->token = $token;
        $this->text = $text;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $subject = $this->text ?? "Um pedido de recuperação de senha foi iniciado para sua conta.";
        return $this->subject($subject)->view('emails.SendMailResetPassword');
    }
}
