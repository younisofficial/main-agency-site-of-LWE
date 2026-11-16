Hi {{ \Illuminate\Support\Str::of($meeting->name)->before(' ') }},

Your free {{ config('booking.duration') }}-minute call with GrowmioTech is booked.

When: {{ $meeting->startIn($meeting->timezone) }} ({{ $meeting->timezone }})
With: Muhammad Younis, lead Laravel developer
@if ($link = \App\Support\Booking::meetingLink())
Join: {{ $link }}
@else
How:  we will email you a video call link before the call.
@endif

A calendar invite is attached, so you can add it to Google Calendar, Outlook or Apple Calendar.

To prepare, it helps to think about:
- what you want to build or fix, and who will use it
- what is not working today
- any deadline or budget range you have in mind

Need a different time? Just reply to this email or message us on WhatsApp: https://wa.me/{{ config('agency.whatsapp') }}

Best regards,
GrowmioTech
{{ \App\Support\Site::url('/') }}
