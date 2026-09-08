<?php

namespace App\Mail;

use App\Models\LeadFollowUp;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailable;

class LeadFollowUpReminder extends Mailable
{
    use Queueable;
    public function __construct(public readonly LeadFollowUp $followUp) {}
    public function envelope(): Envelope { return new Envelope(subject: 'Follow-up due: '.$this->followUp->lead->name); }
    public function content(): Content
    {
        $lead = $this->followUp->lead;
        return new Content(htmlString: '<p>A lead follow-up is due.</p><p><strong>'.e($lead->name).'</strong><br>'.e($lead->email ?: $lead->phone ?: $lead->lead_code).'</p><p>'.e($this->followUp->note ?: 'No follow-up note was added.').'</p>');
    }
}
