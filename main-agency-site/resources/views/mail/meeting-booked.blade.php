New call booked on growmiotech.com

When:     {{ $meeting->startIn(config('booking.timezone')) }} (Pakistan time)
          {{ $meeting->startIn($meeting->timezone) }} ({{ $meeting->timezone }}, their time)
Length:   {{ config('booking.duration') }} minutes

Name:     {{ $meeting->name }}
Email:    {{ $meeting->email }}
@if ($meeting->company)Company:  {{ $meeting->company }}
@endif
@if ($meeting->country)Country:  {{ $meeting->country }}
@endif
@if ($meeting->phone)Phone:    {{ $meeting->phone }}
@endif
@if ($meeting->service)Interest: {{ $meeting->service }}
@endif

About the project:
{{ $meeting->topic ?: '(not given)' }}

@if (! \App\Support\Booking::meetingLink())
TODO: email them a video call link (Google Meet / Zoom) before the call. Reply to this email to reach them.
@endif
The calendar invite is attached. All meetings: {{ \App\Support\Site::url('/admin/meetings') }}
