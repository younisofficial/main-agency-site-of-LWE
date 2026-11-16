Hi {{ \Illuminate\Support\Str::of($meeting->name)->before(' ') }},

Sorry, we can no longer make our call on {{ $meeting->startIn($meeting->timezone) }} ({{ $meeting->timezone }}).

Please pick another time that suits you here: {{ \App\Support\Site::url('/book-a-call') }}
Or reply to this email and we will find a time together.

Best regards,
GrowmioTech
