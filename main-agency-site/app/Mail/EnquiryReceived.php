<?php

namespace App\Mail;

use App\Models\ContactMessage;
use App\Support\Site;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Confirmation sent to the person who filled in the contact form. */
class EnquiryReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public ContactMessage $enquiry) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'We received your message: '.config('agency.name'),
            replyTo: [new Address(Site::email(), config('agency.name'))],
        );
    }

    public function content(): Content
    {
        return new Content(text: 'mail.enquiry-received');
    }
}
