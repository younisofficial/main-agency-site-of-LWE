<?php

namespace App\Mail;

use App\Models\Meeting;
use App\Support\Booking;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** To you: a new call was booked. Includes a calendar invite. */
class MeetingBooked extends Mailable
{
    public function __construct(public Meeting $meeting) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New call booked: '.$this->meeting->name.' on '.$this->meeting->startIn(config('booking.timezone')).' (PKT)',
            replyTo: [new Address($this->meeting->email, $this->meeting->name)],
        );
    }

    public function content(): Content
    {
        return new Content(text: 'mail.meeting-booked');
    }

    public function attachments(): array
    {
        return [Attachment::fromData(fn () => Booking::ics($this->meeting, 'Call with '.$this->meeting->name.($this->meeting->company ? ' ('.$this->meeting->company.')' : '')), 'invite.ics')->withMime('text/calendar')];
    }
}
