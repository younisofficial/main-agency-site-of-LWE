<?php

namespace App\Mail;

use App\Models\Meeting;
use App\Support\Site;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** To the visitor: you cancelled their call from the admin panel. */
class MeetingCancelled extends Mailable
{
    public function __construct(public Meeting $meeting) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your GrowmioTech call needs a new time',
            replyTo: [new Address(Site::email(), config('agency.name'))],
        );
    }

    public function content(): Content
    {
        return new Content(text: 'mail.meeting-cancelled');
    }
}
