@extends('site.layout')
@php use App\Support\Site; $sent = request()->boolean('sent'); @endphp

@section('content')
@include('site.partials.page-hero', [
    'eyebrow' => 'Contact',
    'h1' => 'Tell us about <span class="accent">your project</span>',
    'lead' => 'Book a free 15-minute call, send the form below, email us or message us on WhatsApp. A developer reads every enquiry, not a bot.',
    'buttons' => false,
])

<section class="section">
    <div class="wrap grid gap-12 lg:grid-cols-[1.5fr_1fr]">
        <div id="form" class="scroll-mt-24">
            @if ($sent)
                <div class="card border-gold bg-gold-soft" role="status">
                    <h2 class="!text-2xl">Thanks, your message is in.</h2>
                    <p class="mt-3 text-ink">We’ll read it and reply by email. If it’s urgent, message us on <a href="{{ Site::whatsappUrl() }}" target="_blank" rel="noopener">WhatsApp</a>.</p>
                    <a href="/work" class="link-arrow mt-5">Meanwhile, see our work</a>
                </div>
            @else
                <h2>Send us a message</h2>
                <p class="mt-2 text-muted">Fields marked * are required.</p>
                @if ($errors->any())
                    <div class="mt-6 rounded-xl border border-[#b42318]/40 bg-[#fef3f2] p-4 text-[#7a271a]" role="alert">
                        Please check the highlighted fields below.
                    </div>
                @endif
                <form method="POST" action="{{ route('contact.send') }}" class="mt-8 grid gap-5 sm:grid-cols-2" data-enquiry novalidate>
                    @csrf
                    <input type="hidden" name="source" value="{{ old('source', request('from', '/contact')) }}">
                    <input type="hidden" name="started_at" value="">
                    {{-- Honeypot: hidden from people, bots fill it in --}}
                    <div class="absolute -left-[9999px]" aria-hidden="true">
                        <label for="website">Leave this field empty</label>
                        <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
                    </div>

                    @foreach ([
                        ['name', 'Your name *', 'text', 'name', true],
                        ['email', 'Work email *', 'email', 'email', true],
                        ['company', 'Company', 'text', 'organization', false],
                        ['phone', 'Phone / WhatsApp', 'tel', 'tel', false],
                    ] as [$field, $label, $type, $auto, $req])
                        <div class="field">
                            <label for="{{ $field }}">{{ $label }}</label>
                            <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" value="{{ old($field) }}" autocomplete="{{ $auto }}" @if ($req) required @endif
                                   @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror>
                            @error($field)<p class="error" id="{{ $field }}-error">{{ $message }}</p>@enderror
                        </div>
                    @endforeach

                    <div class="field">
                        <label for="country">Where are you based?</label>
                        <select id="country" name="country">
                            <option value="">Choose…</option>
                            @foreach (['UAE', 'Australia', 'Other'] as $c)<option value="{{ $c }}" @selected(old('country') === $c)>{{ $c }}</option>@endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="service">What do you need?</label>
                        <select id="service" name="service">
                            <option value="">Choose…</option>
                            @foreach ($services as $s)<option value="{{ $s['slug'] }}" @selected(old('service', request('service')) === $s['slug'])>{{ $s['name'] }}</option>@endforeach
                            <option value="other" @selected(old('service') === 'other')>Something else</option>
                        </select>
                    </div>
                    <div class="field sm:col-span-2">
                        <label for="budget">Rough budget (optional)</label>
                        <input id="budget" name="budget" type="text" value="{{ old('budget') }}" placeholder="e.g. USD 3,000–5,000, or “not sure yet”">
                    </div>
                    <div class="field sm:col-span-2">
                        <label for="message">About your project *</label>
                        <textarea id="message" name="message" rows="6" required @error('message') aria-invalid="true" aria-describedby="message-error" @enderror placeholder="What are you building, what’s not working today, and any deadline we should know about.">{{ old('message') }}</textarea>
                        @error('message')<p class="error" id="message-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit" class="btn btn-gold">Send message</button>
                        <p class="mt-3 text-sm text-muted">We only use your details to reply to you (see our <a href="/privacy-policy">privacy policy</a>). Happy to sign an NDA before you share anything sensitive.</p>
                    </div>
                </form>
            @endif
        </div>

        <aside class="space-y-6">
            <div class="dark card !bg-ink text-white/80" id="book-a-call">
                <h2 class="!text-xl !text-white">Book a free 15-minute call</h2>
                <p class="mt-3">A quick video call with the developer who would do the work. We’ll ask about your project and tell you honestly if we can help.</p>
                <a href="{{ Site::bookingUrl() }}" class="btn btn-gold mt-5 w-full" data-cta="contact-book" @if (Site::bookingIsExternal()) target="_blank" rel="noopener" @endif>Pick a time that suits you</a>
                <p class="mt-3 text-sm text-white/60">Times are shown in your own time zone.</p>
            </div>
            <div class="card">
                <h2 class="!text-xl">Other ways to reach us</h2>
                <ul class="mt-5 space-y-4">
                    <li class="flex gap-3">@include('site.partials.icon', ['name' => 'mail', 'class' => 'size-6 shrink-0 text-gold-ink'])<div><p class="text-sm text-muted">Email</p><a href="mailto:{{ Site::email() }}" class="font-semibold">{{ Site::email() }}</a></div></li>
                    <li class="flex gap-3">@include('site.partials.icon', ['name' => 'whatsapp', 'class' => 'size-6 shrink-0 text-whatsapp'])<div><p class="text-sm text-muted">WhatsApp / phone</p><a href="{{ Site::whatsappUrl() }}" class="font-semibold" target="_blank" rel="noopener">{{ config('agency.phone_international') }}</a></div></li>
                    <li class="flex gap-3">@include('site.partials.icon', ['name' => 'clock', 'class' => 'size-6 shrink-0 text-gold-ink'])<div><p class="text-sm text-muted">Hours</p><p class="font-semibold text-ink">{{ config('agency.hours_international') }}</p></div></li>
                    <li class="flex gap-3">@include('site.partials.icon', ['name' => 'globe', 'class' => 'size-6 shrink-0 text-gold-ink'])<div><p class="text-sm text-muted">Location</p><p class="font-semibold text-ink">{{ config('agency.location_line') }}</p></div></li>
                </ul>
            </div>
        </aside>
    </div>
</section>
@endsection
