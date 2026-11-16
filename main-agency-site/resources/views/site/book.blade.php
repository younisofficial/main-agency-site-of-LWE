@extends('site.layout')
@php
    use App\Support\Site;
    $pkt = config('booking.timezone');
    $slotJson = collect($slots)->map(fn ($s) => $s->toIso8601ZuluString())->values();
@endphp

@section('content')
@include('site.partials.page-hero', [
    'eyebrow' => 'Book a call',
    'h1' => 'Schedule a free <span class="accent">15-minute call</span>',
    'lead' => 'Pick a time that suits you. Times are shown in your own time zone, and you will get a calendar invite by email straight away.',
    'buttons' => false,
])

<section class="section" id="booking">
    <div class="wrap grid gap-12 lg:grid-cols-[1.6fr_1fr]">
        <div class="min-w-0">
            @if ($meeting)
                <div class="card border-gold bg-gold-soft" role="status">
                    <h2 class="!text-2xl">You’re booked in. See you soon!</h2>
                    <p class="mt-4 text-lg text-ink"><strong>{{ $meeting->startIn($meeting->timezone) }}</strong> <span class="text-muted">({{ $meeting->timezone }})</span></p>
                    <p class="mt-1 text-muted">That is {{ $meeting->startIn($pkt) }} in Pakistan.</p>
                    <p class="mt-4 text-ink">A confirmation with a calendar invite is on its way to <strong>{{ $meeting->email }}</strong>.
                        @if (! \App\Support\Booking::meetingLink()) We will email you the video call link before the call. @endif</p>
                    <div class="mt-6 flex flex-wrap gap-x-6 gap-y-3">
                        <a href="/work" class="link-arrow">See our work while you wait</a>
                        <a href="{{ Site::whatsappUrl('Hi GrowmioTech, I just booked a call for '.$meeting->startIn($meeting->timezone).'.') }}" class="link-arrow" target="_blank" rel="noopener">Message us on WhatsApp</a>
                    </div>
                </div>
            @elseif (! count($slots))
                <div class="card bg-cream">
                    <h2 class="!text-2xl">No free times right now</h2>
                    <p class="mt-3 text-muted">Message us on WhatsApp or email and we will find a time together.</p>
                    @include('site.partials.cta-buttons', ['class' => 'mt-6', 'where' => 'book-empty'])
                </div>
            @else
                <form method="POST" action="{{ route('book.store') }}" data-booking novalidate>
                    @csrf
                    <input type="hidden" name="timezone" value="{{ old('timezone', $pkt) }}" data-tz-input>
                    <div class="absolute -left-[9999px]" aria-hidden="true"><label for="website">Leave this field empty</label><input type="text" name="website" id="website" tabindex="-1" autocomplete="off"></div>

                    @if ($errors->any())
                        <div class="mb-6 rounded-xl border border-[#b42318]/40 bg-[#fef3f2] p-4 text-[#7a271a]" role="alert">
                            @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                        </div>
                    @endif

                    <h2 class="!text-2xl"><span class="text-gold-ink">1.</span> Choose a time</h2>
                    <p class="mt-2 text-sm text-muted" data-tz-label>Times below are in Pakistan time (PKT).</p>

                    {{-- Enhanced picker (filled by JavaScript) --}}
                    <div class="mt-5 hidden" data-picker>
                        <div class="-mx-1 flex gap-2 overflow-x-auto px-1 pb-2" role="group" aria-label="Choose a day" data-days></div>
                        <div class="mt-4 grid grid-cols-3 gap-2 sm:grid-cols-4" role="group" aria-label="Choose a time" data-times></div>
                    </div>

                    {{-- Works without JavaScript too --}}
                    <div class="field mt-5" data-fallback>
                        <label for="slot">Available times</label>
                        <select id="slot" name="slot" required class="max-w-full truncate">
                            <option value="">Choose a time…</option>
                            @foreach ($slots as $s)
                                <option value="{{ $s->toIso8601ZuluString() }}" @selected(old('slot') === $s->toIso8601ZuluString())>
                                    {{ $s->copy()->setTimezone($pkt)->format('D j M, g:i a') }} PKT · {{ $s->copy()->setTimezone('Asia/Dubai')->format('g:i a') }} Dubai · {{ $s->copy()->setTimezone('Australia/Sydney')->format('g:i a') }} Sydney
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <p class="mt-4 hidden rounded-xl border border-gold/60 bg-gold-soft px-4 py-3 font-semibold text-ink" data-summary aria-live="polite"></p>

                    <h2 class="mt-12 !text-2xl"><span class="text-gold-ink">2.</span> Your details</h2>
                    <div class="mt-6 grid gap-5 sm:grid-cols-2">
                        @foreach ([['name', 'Your name *', 'text', 'name', true], ['email', 'Work email *', 'email', 'email', true], ['company', 'Company', 'text', 'organization', false], ['phone', 'WhatsApp / phone', 'tel', 'tel', false]] as [$f, $label, $type, $auto, $req])
                            <div class="field">
                                <label for="{{ $f }}">{{ $label }}</label>
                                <input id="{{ $f }}" name="{{ $f }}" type="{{ $type }}" value="{{ old($f) }}" autocomplete="{{ $auto }}" @if ($req) required @endif @error($f) aria-invalid="true" @enderror>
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
                            <label for="service">What is it about?</label>
                            <select id="service" name="service">
                                <option value="">Choose…</option>
                                @foreach ($services as $s)<option value="{{ $s['slug'] }}" @selected(old('service', request('service')) === $s['slug'])>{{ $s['name'] }}</option>@endforeach
                            </select>
                        </div>
                        <div class="field sm:col-span-2">
                            <label for="topic">Anything we should know before the call?</label>
                            <textarea id="topic" name="topic" rows="4" placeholder="A sentence or two about your project helps us prepare.">{{ old('topic') }}</textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-gold mt-7">@include('site.partials.icon', ['name' => 'calendar', 'class' => 'size-5']) Confirm my call</button>
                    <p class="mt-3 text-sm text-muted">Free, no obligation. We use your details only to arrange the call. See our <a href="/privacy-policy">privacy policy</a>.</p>
                    <script type="application/json" id="booking-slots">{!! json_encode($slotJson, JSON_HEX_TAG) !!}</script>
                </form>
            @endif
        </div>

        <aside class="min-w-0 space-y-6">
            <div class="card bg-cream">
                <h2 class="!text-xl">What happens on the call</h2>
                <ul class="check-list mt-5 space-y-3">
                    <li>You tell us what you need and what isn’t working today</li>
                    <li>We ask a few questions and give you an honest opinion</li>
                    <li>If it’s a fit, we follow up with a written scope and quote</li>
                    <li>No sales pitch, and no obligation</li>
                </ul>
            </div>
            <div class="card">
                <div class="flex items-center gap-4">
                    <img src="{{ config('content.team')[0]['photo'] }}" alt="Muhammad Younis, lead Laravel developer" width="64" height="64" class="size-16 rounded-xl object-cover" loading="lazy" decoding="async">
                    <div><p class="font-semibold text-ink">Muhammad Younis</p><p class="text-sm text-muted">Lead Laravel developer, on every call</p></div>
                </div>
                <p class="mt-5 text-sm text-muted">Prefer to message first? <a href="{{ Site::whatsappUrl() }}" target="_blank" rel="noopener">WhatsApp</a> or <a href="mailto:{{ Site::email() }}">email</a>.</p>
            </div>
        </aside>
    </div>
</section>
@endsection
