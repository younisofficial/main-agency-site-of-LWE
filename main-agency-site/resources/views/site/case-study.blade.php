@extends('site.layout')

@section('content')
@include('site.partials.page-hero', [
    'eyebrow' => 'Case study · '.$case['type'],
    'h1' => e($case['h1']),
    'lead' => $case['summary'],
    'buttons' => false,
])

<div class="bg-ink">
    <div class="wrap">
        <figure class="overflow-hidden rounded-t-2xl border border-b-0 border-white/10">
            <div class="aspect-[2/1]">@include('site.partials.cover', ['case' => $case, 'eager' => true])</div>
        </figure>
    </div>
</div>

<section class="section !pt-14">
    <div class="wrap grid gap-14 lg:grid-cols-[1.7fr_1fr]">
        <div class="space-y-14">
            <div>
                <p class="eyebrow">01 · Challenge</p>
                <h2>The challenge</h2>
                <div class="mt-5 space-y-5 text-lg">@foreach ($case['challenge'] as $p)<p>{{ $p }}</p>@endforeach</div>
            </div>
            <div>
                <p class="eyebrow">02 · What we built</p>
                <h2>What we built</h2>
                <div class="mt-8 grid gap-5">
                    @foreach ($case['built'] as [$title, $text])
                        <article class="card"><h3>{{ $title }}</h3><p class="mt-2 text-muted">{{ $text }}</p></article>
                    @endforeach
                </div>
            </div>
            <div>
                <p class="eyebrow">03 · Tech stack</p>
                <h2>Tech stack</h2>
                <div class="mt-6">@include('site.partials.stack', ['items' => $case['stack']])</div>
            </div>
            <div>
                <p class="eyebrow">04 · Result</p>
                <h2>Result</h2>
                <div class="mt-5 space-y-5 text-lg">@foreach ($case['result'] as $p)<p>{{ $p }}</p>@endforeach</div>
                @if ($case['url'])
                    <p class="mt-6"><a href="{{ $case['url'] }}" target="_blank" rel="noopener" class="btn btn-line">Visit {{ parse_url($case['url'], PHP_URL_HOST) }} @include('site.partials.icon', ['name' => 'external', 'class' => 'size-4'])</a></p>
                @endif
            </div>
        </div>

        <aside class="space-y-6 lg:sticky lg:top-24 lg:h-max">
            <div class="card bg-cream">
                <h2 class="!text-xl">Want something similar?</h2>
                <p class="mt-3 text-muted">Tell us what you need. You’ll talk to the developer who built this.</p>
                <a href="{{ \App\Support\Site::bookingUrl() }}" class="btn btn-gold mt-5 w-full" data-cta="case-book" @if (\App\Support\Site::bookingIsExternal()) target="_blank" rel="noopener" @endif>Book a free 15-min call</a>
                <a href="{{ \App\Support\Site::whatsappUrl('Hi GrowmioTech, I read the '.$case['name'].' case study and would like something similar.') }}" class="btn btn-line mt-3 w-full" data-cta="case-whatsapp" target="_blank" rel="noopener">WhatsApp</a>
            </div>
            <div class="card">
                <h2 class="!text-xl">Services used</h2>
                <ul class="mt-4 space-y-2.5">
                    @foreach ($services as $s)<li><a href="/services/{{ $s['slug'] }}" class="link-arrow">{{ $s['name'] }}</a></li>@endforeach
                </ul>
                @if (count($posts))
                    <h2 class="mt-8 !text-xl">Related reading</h2>
                    <ul class="mt-4 space-y-2.5">
                        @foreach ($posts as $p)<li><a href="/blog/{{ $p['slug'] }}">{{ $p['h1'] }}</a></li>@endforeach
                    </ul>
                @endif
            </div>
        </aside>
    </div>
</section>

<section class="section bg-cream">
    <div class="wrap">
        <h2>More case studies</h2>
        <div class="mt-10 grid gap-6 md:grid-cols-2">
            @foreach ($others as $other)
                @include('site.partials.case-card', ['case' => $other])
            @endforeach
        </div>
    </div>
</section>

@include('site.partials.cta-band', ['where' => 'case-band'])
@endsection
