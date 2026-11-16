Hi {{ \Illuminate\Support\Str::of($enquiry->name)->before(' ') }},

Thanks for getting in touch with GrowmioTech. Your message has arrived and Muhammad Younis, our lead Laravel developer, will read it personally and reply to this email address.

If it would help to talk it through, you can also:
@if (\App\Support\Site::bookingIsExternal())
- Book a free 15-minute call: {{ \App\Support\Site::bookingUrl() }}
@endif
- Message us on WhatsApp: https://wa.me/{{ config('agency.whatsapp') }}
- See our recent work: {{ \App\Support\Site::url('/work') }}

If you'd like us to sign an NDA before you share more detail, just reply and say so.

For reference, this is what you sent:
"{{ \Illuminate\Support\Str::limit($enquiry->message, 600) }}"

Best regards,
GrowmioTech
{{ config('agency.location_line') }}
{{ \App\Support\Site::url('/') }}
