<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEnquiryRequest;
use App\Mail\EnquiryReceived;
use App\Mail\NewEnquiry;
use App\Models\ContactMessage;
use App\Support\Site;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * International contact form. Every enquiry is saved (so it shows in /admin) and
 * emailed to config('agency.email'). If email is not set up yet, the message is
 * still saved and the visitor still sees "thank you".
 */
class EnquiryController extends Controller
{
    public function store(StoreEnquiryRequest $request)
    {
        // Honeypot: real people never see or fill the hidden "website" field. Pretend it worked, save nothing.
        if ($request->filled('website')) {
            return redirect('/contact?sent=1#form');
        }

        $data = $request->validated();

        // Bots usually submit in under 3 seconds. Pretend it worked, save nothing.
        $started = (int) ($data['started_at'] ?? 0);
        if ($started > 0 && (time() - $started) < 3) {
            return redirect('/contact?sent=1#form');
        }

        $serviceName = collect(config('content.services'))->firstWhere('slug', $data['service'] ?? null)['name'] ?? (($data['service'] ?? null) === 'other' ? 'Something else' : null);

        $enquiry = ContactMessage::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'company' => $data['company'] ?? null,
            'country' => $data['country'] ?? null,
            'phone' => $data['phone'] ?? null,
            'services' => isset($data['service']) && $data['service'] !== 'other' ? [$data['service']] : null,
            'plan' => $serviceName ? 'International: '.$serviceName : 'International enquiry',
            'budget' => $data['budget'] ?? null,
            'message' => $data['message'],
            'source' => $data['source'] ?? '/contact',
        ]);

        try {
            // To you: hello@ + your Gmail (config agency.notify_emails)
            Mail::to(array_values(array_unique(config('agency.notify_emails'))))->send(new NewEnquiry($enquiry, $serviceName));
            // To the visitor: a short, honest confirmation that the message arrived
            Mail::to($enquiry->email, $enquiry->name)->send(new EnquiryReceived($enquiry));
        } catch (\Throwable $e) {
            // Mail not configured yet: the enquiry is safe in the database / admin panel.
            Log::warning('Enquiry email could not be sent: '.$e->getMessage(), ['enquiry' => $enquiry->id]);
        }

        \App\Support\AdminAlert::whatsapp("✉️ New enquiry on growmiotech.com\n{$enquiry->name}".($enquiry->company ? " ({$enquiry->company})" : '')."\n{$enquiry->email}\n".Site::url('/admin'));

        return redirect('/contact?sent=1#form');
    }
}
