<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactMessageMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public function __construct(
        public string $senderName,
        public string $senderEmail,
        public string $contactSubject,
        public string $body,
    ) {
    }

    public function build(): self
    {
        return $this
            ->subject('Message de contact - '.$this->contactSubject)
            ->replyTo($this->senderEmail, $this->senderName)
            ->view('emails.contact.new-admin');
    }
}
