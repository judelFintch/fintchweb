<?php

namespace App\Mail;

use App\Models\QuoteRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class QuoteRequestReceivedMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public function __construct(public QuoteRequest $quoteRequest)
    {
    }

    public function build(): self
    {
        return $this
            ->subject(__('Votre demande de devis a été reçue'))
            ->view('emails.quotes.received-client');
    }
}
