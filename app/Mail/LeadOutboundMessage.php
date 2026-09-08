<?php

namespace App\Mail;

use App\Models\LeadMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailable;

class LeadOutboundMessage extends Mailable
{
    use Queueable;
    public function __construct(public readonly LeadMessage $message) {}
    public function envelope(): Envelope { return new Envelope(subject: $this->message->subject); }
    public function content(): Content { return new Content(htmlString: (string) $this->message->body); }
}
