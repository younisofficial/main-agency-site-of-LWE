@extends('site.layout')
@php use App\Support\Site; @endphp

@section('content')
@include('site.partials.page-hero', [
    'eyebrow' => 'Hire a Laravel developer',
    'h1' => 'Hire a remote Laravel developer <span class="accent">who shows you working code every week</span>',
    'lead' => 'Add an experienced Laravel developer to your business or agency by the hour, by the project or by the month. No recruitment process, no long contract to start, and you own all the code.',
])

<section class="section">
    <div class="wrap grid gap-14 lg:grid-cols-[1.6fr_1fr]">
        <div class="space-y-5 text-lg">
            <h2>Why teams hire a Laravel developer from GrowmioTech</h2>
            <p>Finding a good Laravel developer is slow. Local hiring in Dubai, Sydney or Melbourne takes months and a full-time salary. Freelance marketplaces are quick, but you are gambling on a stranger’s profile. Big outsourcing firms want a big contract before you have even met the developer.</p>
            <p>We keep it simple. You talk to Muhammad Younis, our lead Laravel developer, on a free 15-minute call. If it is a fit, you start with a small paid task or a fixed first release, see the code in your own repository and decide from there.</p>
            <p>Most of our work is building and looking after real business systems: a <a href="/work/waflow-hub">WhatsApp CRM running 15+ numbers from one inbox</a>, a live <a href="/work/onetechsmart">Laravel e-commerce store</a> and an <a href="/work/academy-lms">academy LMS</a> used every day.</p>
        </div>
        <aside class="card h-max bg-cream">
            <h2 class="!text-xl">What you get</h2>
            <ul class="check-list mt-5 space-y-3">
                <li>A Laravel developer with 3 years of hands-on experience</li>
                <li>Laravel, PHP 8, MySQL, Vue.js, Node.js, REST APIs, queues</li>
                <li>Work in your Git repository, tools and stand-ups</li>
                <li>A demo of working software every week</li>
                <li>NDA on request, full code ownership on payment</li>
                <li>Working day overlaps the UAE fully and Australian afternoons</li>
            </ul>
        </aside>
    </div>
</section>

<section class="section bg-cream">
    <div class="wrap">
        <p class="eyebrow">Ways to hire</p>
        <h2>Hourly, per project or a dedicated developer</h2>
        <div class="mt-10">@include('site.partials.engagements')</div>
        @include('site.partials.cta-buttons', ['class' => 'mt-10', 'where' => 'hire-models', 'whatsappText' => 'Hi GrowmioTech, I’d like to hire a Laravel developer.'])
    </div>
</section>

<section class="section">
    <div class="wrap">
        <p class="eyebrow">Compare</p>
        <h2>How we compare to the alternatives</h2>
        <p class="lead mt-4">Every option below can work. This is an honest view of the trade-offs.</p>
        <div class="mt-10">@include('site.partials.compare')</div>
    </div>
</section>

<section class="section bg-cream">
    <div class="wrap">
        <p class="eyebrow">Low-risk start</p>
        <h2>Three ways to try us without a big commitment</h2>
        <div class="mt-10">@include('site.partials.start-small')</div>
    </div>
</section>

<section class="section">
    <div class="wrap grid gap-12 lg:grid-cols-2">
        <div>
            <p class="eyebrow">What we can take on</p>
            <h2>Laravel work we take on</h2>
            <ul class="mt-8 grid gap-4">
                @foreach (config('content.services') as $s)
                    <li class="card card-hover flex items-center gap-4 !p-5">
                        <span class="icon-tile size-11">@include('site.partials.icon', ['name' => $s['icon'], 'class' => 'size-5'])</span>
                        <a href="/services/{{ $s['slug'] }}" class="stretched font-semibold text-ink no-underline">{{ $s['name'] }}</a>
                    </li>
                @endforeach
            </ul>
        </div>
        <div>
            <p class="eyebrow">Getting started</p>
            <h2>From first message to first commit</h2>
            <ol class="mt-8 space-y-6">
                @foreach (config('content.process') as $i => [$step, $text])
                    <li class="flex gap-5">
                        <span class="font-serif text-3xl italic text-gold-ink">0{{ $i + 1 }}</span>
                        <div><h3>{{ $step }}</h3><p class="mt-1 text-muted">{{ $text }}</p></div>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>

<section class="section bg-cream">
    <div class="wrap grid gap-10 lg:grid-cols-[1fr_1.7fr] lg:items-center">
        <div>
            <p class="eyebrow">Your developer</p>
            <h2>Meet the developer before you hire</h2>
            <p class="mt-4 text-muted">The free call is with the developer, not a salesperson. Ask anything about your project, our code or how we work.</p>
        </div>
        @include('site.partials.team')
    </div>
</section>

@include('site.partials.faq', ['faqs' => config('content.hire_faqs'), 'heading' => 'Questions about hiring a Laravel developer'])

@include('site.partials.cta-band', ['where' => 'hire-band', 'heading' => 'Need Laravel help this month? <span class="accent">Let’s talk this week.</span>'])
@endsection
