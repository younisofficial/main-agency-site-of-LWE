@extends('site.layout')

@section('content')
@include('site.partials.page-hero', [
    'eyebrow' => $service['name'],
    'h1' => e($service['h1']),
    'lead' => $service['lead'],
])

<section class="section">
    <div class="wrap grid gap-14 lg:grid-cols-[1.6fr_1fr]">
        <div>
            <h2>{{ $service['slug'] === 'white-label-laravel-development' ? 'Why agencies use a white-label Laravel team' : 'Why teams come to us' }}</h2>
            <div class="mt-6 space-y-5 text-lg">
                @foreach ($service['intro'] as $p)<p>{{ $p }}</p>@endforeach
            </div>
        </div>
        <aside class="card h-max bg-cream">
            <h2 class="!text-xl">This is for you if…</h2>
            <ul class="check-list mt-5 space-y-3">
                @foreach ($service['for_whom'] as $item)<li>{{ $item }}</li>@endforeach
            </ul>
        </aside>
    </div>
</section>

<section class="section bg-cream">
    <div class="wrap">
        <p class="eyebrow">Scope</p>
        <h2>{{ $service['offers_heading'] }}</h2>
        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($service['offers'] as [$title, $text])
                <article class="card">
                    <h3>{{ $title }}</h3>
                    <p class="mt-2 text-muted">{{ $text }}</p>
                </article>
            @endforeach
        </div>
        @isset($service['note'])
            <p class="mt-10 max-w-3xl rounded-2xl border border-gold/50 bg-gold-soft p-6 text-ink">{{ $service['note'] }}</p>
        @endisset
        @include('site.partials.cta-buttons', ['class' => 'mt-10', 'where' => 'service-scope', 'whatsappText' => 'Hi GrowmioTech, I’m interested in '.$service['name'].'.'])
    </div>
</section>

<section class="section">
    <div class="wrap">
        <p class="eyebrow">Proof</p>
        <h2>Related work</h2>
        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @foreach ($work as $case)
                @include('site.partials.case-card', ['case' => $case])
            @endforeach
        </div>
    </div>
</section>

<section class="section bg-cream">
    <div class="wrap grid gap-12 lg:grid-cols-2">
        <div>
            <p class="eyebrow">How we work</p>
            <h2>What working with us looks like</h2>
            <ol class="mt-8 space-y-6">
                @foreach (config('content.process') as $i => [$step, $text])
                    <li class="flex gap-5">
                        <span class="font-serif text-3xl italic text-gold-ink">0{{ $i + 1 }}</span>
                        <div><h3>{{ $step }}</h3><p class="mt-1 text-muted">{{ $text }}</p></div>
                    </li>
                @endforeach
            </ol>
        </div>
        <div>
            <p class="eyebrow">Tech stack</p>
            <h2>What we use</h2>
            <div class="mt-8">@include('site.partials.stack')</div>
            <div class="mt-12 border-t border-line pt-8">
                <h3>Guarantees we can actually keep</h3>
                <ul class="check-list mt-4 space-y-2.5">
                    @foreach (config('content.promises') as [$title, $text])<li><strong class="text-ink">{{ $title }}.</strong> {{ $text }}</li>@endforeach
                </ul>
            </div>
        </div>
    </div>
</section>

@include('site.partials.faq', ['faqs' => $service['faqs'], 'heading' => 'Questions about '.mb_strtolower($service['name'] === 'AI Integrations' ? 'AI integrations' : $service['name'])])

@if (count($posts))
<section class="section bg-cream">
    <div class="wrap">
        <p class="eyebrow">Further reading</p>
        <h2>From the blog</h2>
        <div class="mt-10 grid gap-6 md:grid-cols-2">
            @foreach ($posts as $post)
                @include('site.partials.post-card', ['post' => $post])
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="section">
    <div class="wrap">
        <h2 class="!text-2xl">Other services</h2>
        <ul class="mt-6 flex flex-wrap gap-3">
            @foreach ($others as $other)
                <li><a href="/services/{{ $other['slug'] }}" class="btn btn-line btn-sm">{{ $other['name'] }}</a></li>
            @endforeach
            <li><a href="/uae" class="btn btn-line btn-sm">Working with UAE clients</a></li>
            <li><a href="/australia" class="btn btn-line btn-sm">Working with Australian clients</a></li>
        </ul>
    </div>
</section>

@include('site.partials.cta-band', ['where' => 'service-band'])
@endsection
