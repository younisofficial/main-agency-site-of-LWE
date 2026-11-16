@php use App\Support\Site; $person = config('content.team')[0]; $linkedin = config('agency.founder_linkedin'); @endphp
<article class="card grid gap-7 sm:grid-cols-[auto_1fr] sm:items-start {{ $class ?? '' }}">
    <img src="{{ $person['photo'] }}" alt="{{ $person['name'] }}, {{ $person['role'] }} at {{ config('agency.name') }}" width="160" height="160" loading="lazy" decoding="async"
         class="size-32 rounded-2xl object-cover ring-4 ring-gold-soft sm:size-40">
    <div>
        <h3 class="!text-2xl">{{ $person['name'] }}</h3>
        <p class="font-semibold text-gold-ink">{{ $person['role'] }}</p>
        <p class="mt-3 text-muted">{{ $person['bio'] }}</p>
        <ul class="check-list mt-5 grid gap-2 text-[0.95rem] sm:grid-cols-2">
            @foreach ($person['facts'] as $fact)<li>{{ $fact }}</li>@endforeach
        </ul>
        <div class="mt-6 flex flex-wrap items-center gap-x-6 gap-y-3">
            <a href="{{ Site::bookingUrl() }}" class="btn btn-dark btn-sm" data-cta="founder-book" @if (Site::bookingIsExternal()) target="_blank" rel="noopener" @endif>Book a call with {{ explode(' ', $person['name'])[1] ?? $person['name'] }}</a>
            @if ($linkedin)<a href="{{ $linkedin }}" class="link-arrow" target="_blank" rel="noopener me">LinkedIn profile</a>@endif
        </div>
    </div>
</article>
