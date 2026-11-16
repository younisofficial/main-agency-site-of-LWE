<?php

namespace App\Http\Controllers;

use App\Mail\MeetingBooked;
use App\Mail\MeetingConfirmed;
use App\Models\Meeting;
use App\Support\AdminAlert;
use App\Support\Booking;
use App\Support\Seo;
use App\Support\Site;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

/** /book-a-call: visitors pick a free slot; you get notified; the meeting shows in /admin/meetings. */
class BookingController extends Controller
{
    public function show(Request $request)
    {
        $meeting = $request->boolean('booked') && session('meeting_id') ? Meeting::find(session('meeting_id')) : null;

        return view('site.book', [
            'seo' => Seo::make([
                'title' => 'Book a Free 15-minute Call | GrowmioTech',
                'description' => 'Pick a time that suits you for a free 15-minute video call with Laravel developer Muhammad Younis. Times are shown in your own time zone.',
                'path' => '/book-a-call',
                'breadcrumbs' => [['Book a call', '/book-a-call']],
                'noindex' => (bool) $meeting,
            ]),
            'slots' => $meeting ? [] : Booking::availableSlots(),
            'meeting' => $meeting,
            'services' => config('content.services'),
        ]);
    }

    public function store(Request $request)
    {
        if ($request->filled('website')) {   // honeypot
            return redirect('/book-a-call');
        }

        $data = $request->validate([
            'slot' => ['required', 'date'],
            'timezone' => ['nullable', 'timezone:all'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:160'],
            'company' => ['nullable', 'string', 'max:160'],
            'country' => ['nullable', 'string', 'in:UAE,Australia,Other'],
            'phone' => ['nullable', 'string', 'max:40'],
            'service' => ['nullable', 'string', 'max:80'],
            'topic' => ['nullable', 'string', 'max:3000'],
        ], [
            'slot.required' => 'Please pick a time for the call.',
            'name.required' => 'Please tell us your name.',
            'email.required' => 'Please add your email so we can send the invite.',
        ]);

        $slot = Carbon::parse($data['slot'])->utc();

        $meeting = DB::transaction(function () use ($slot, $data) {
            if (! Booking::isAvailable($slot)) {
                return null;
            }

            return Meeting::create([
                'token' => Str::random(32),
                'starts_at' => $slot,
                'ends_at' => $slot->copy()->addMinutes(config('booking.duration')),
                'timezone' => $data['timezone'] ?? config('booking.timezone'),
                'name' => $data['name'],
                'email' => $data['email'],
                'company' => $data['company'] ?? null,
                'country' => $data['country'] ?? null,
                'phone' => $data['phone'] ?? null,
                'service' => collect(config('content.services'))->firstWhere('slug', $data['service'] ?? null)['name'] ?? null,
                'topic' => $data['topic'] ?? null,
            ]);
        });

        if (! $meeting) {
            return back()->withInput()->withErrors(['slot' => 'Sorry, that time was just taken. Please pick another one.']);
        }

        try {
            Mail::to(array_values(array_unique(config('agency.notify_emails'))))->send(new MeetingBooked($meeting));
            Mail::to($meeting->email, $meeting->name)->send(new MeetingConfirmed($meeting));
        } catch (\Throwable $e) {
            Log::warning('Meeting email failed: '.$e->getMessage(), ['meeting' => $meeting->id]);
        }

        AdminAlert::whatsapp("📅 New call booked on growmiotech.com\n{$meeting->name}".($meeting->company ? " ({$meeting->company})" : '')
            ."\n".$meeting->startIn(config('booking.timezone'))." PKT\n{$meeting->email}\n".Site::url('/admin/meetings'));

        return redirect('/book-a-call?booked=1#booking')->with('meeting_id', $meeting->id);
    }
}
