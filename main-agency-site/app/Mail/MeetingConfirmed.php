<?php

namespace App\Mail;

use App\Models\Meeting;
use App\Support\Booking;
use App\Support\Site;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** To the visitor: their call is booked. Includes a calendar invite. */
class MeetingConfirmed extends Mailable
{
    public function __construct(public Meeting $meeting) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your call with GrowmioTech: '.$this->meeting->startIn($this->meeting->timezone),
            replyTo: [new Address(Site::email(), config('agency.name'))],
        );
    }

    public function content(): Content
    {
        return new Content(text: 'mail.meeting-confirmed');
    }

    public function attachments(): array
    {
        return [Attachment::fromData(fn () => Booking::ics($this->meeting, 'Call with GrowmioTech (Muhammad Younis)'), 'invite.ics')->withMime('text/calendar')];
    }
}
