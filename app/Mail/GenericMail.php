<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class GenericMail extends Mailable
{
    use Queueable, SerializesModels;

    public $messageContent;
    public $fromEmail;

    /**
     * Create a new message instance.
     */
    public function __construct($messageContent, $fromEmail)
    {
        $this->messageContent = $messageContent;
        $this->fromEmail = $fromEmail;
    }

    /**
     * Build the message.
     */
    public function build()
    {

        return $this->from($this->fromEmail)
                    ->subject('Notification')
                    ->view('emails.generic')
                    ->with([
                        'messageContent' => $this->messageContent
                    ]);
    }
}
