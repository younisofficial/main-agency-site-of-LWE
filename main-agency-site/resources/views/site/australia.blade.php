@extends('site.layout')

@section('content')
@include('site.partials.page-hero', [
    'eyebrow' => 'For Australian businesses and agencies',
    'h1' => 'Offshore Laravel developers <span class="accent">for Australian teams</span>',
    'lead' => 'A small Laravel studio in Pakistan working with Australian businesses and agencies. White-label if you need it, NDA on request, code in your repository, and a working day that overlaps your afternoon.',
])

<section class="section">
    <div class="wrap grid gap-14 lg:grid-cols-[1.6fr_1fr]">
        <div class="space-y-5 text-lg">
            <h2>Offshore, without the usual offshore headaches</h2>
            <p>If you have hired offshore before, you probably know the bad version: a sales team that promises everything, a developer you never meet, silence for two weeks, then a demo that isn’t what you asked for. It is why a lot of Australian teams stopped trying.</p>
            <p>We work differently because we are small. The developer on your first call is the one writing your code. You get a demo every week, so problems show up in days, not months. And you own everything from the start: the repository, the server, the accounts.</p>
            <p>For agencies, we work <a href="/services/white-label-laravel-development">white-label</a>: your brand, your project management, your client relationship. We are the Laravel capacity behind it.</p>
        </div>
        <aside class="card h-max bg-cream">
            <h2 class="!text-xl">Time zones, honestly</h2>
            <ul class="check-list mt-5 space-y-3">
                <li>Sydney &amp; Melbourne: 5 hours ahead of us (6 in daylight saving)</li>
                <li>Brisbane: 5 hours ahead</li>
                <li>Perth: 3 hours ahead, so most of the day overlaps</li>
                <li>Our day overlaps your afternoon, and we can start early for calls in your morning</li>
            </ul>
        </aside>
    </div>
</section>

<section class="section bg-cream">
    <div class="wrap">
        <p class="eyebrow">How Australian teams use us</p>
        <h2>Three common set-ups</h2>
        <div class="mt-10 grid gap-6 lg:grid-cols-3">
            <article class="card">
                <h3>Agency overflow (white-label)</h3>
                <p class="mt-2 text-muted">You sell and manage the project. We build the Laravel parts under your name, in your tools, and never contact your client.</p>
                <a href="/services/white-label-laravel-development" class="link-arrow mt-4">White-label Laravel</a>
            </article>
            <article class="card">
                <h3>A project with a fixed scope</h3>
                <p class="mt-2 text-muted">A new web app, portal or CRM with a written scope and fixed price, built in weekly cycles you can see and test.</p>
                <a href="/services/custom-web-app-development" class="link-arrow mt-4">Custom web apps</a>
            </article>
            <article class="card">
                <h3>A dedicated remote developer</h3>
                <p class="mt-2 text-muted">A Laravel developer on your product every week, in your stand-ups and your repository, billed monthly.</p>
                <a href="/services/laravel-development" class="link-arrow mt-4">Laravel development</a>
            </article>
        </div>
        <div class="mt-12 grid gap-6 md:grid-cols-3">
            <div class="card !bg-ink text-white/80"><p class="font-semibold text-gold-light">NDA-friendly</p><p class="mt-2">We sign your NDA before you share project details.</p></div>
            <div class="card !bg-ink text-white/80"><p class="font-semibold text-gold-light">Your IP</p><p class="mt-2">Code in your repository. Full ownership transfers on payment.</p></div>
            <div class="card !bg-ink text-white/80"><p class="font-semibold text-gold-light">Low-risk start</p><p class="mt-2">Start with a small job or a few hours before committing to more.</p></div>
        </div>
        @include('site.partials.cta-buttons', ['class' => 'mt-10', 'where' => 'australia', 'whatsappText' => 'Hi GrowmioTech, I’m in Australia and would like to discuss Laravel work.'])
    </div>
</section>

<section class="section">
    <div class="wrap">
        <p class="eyebrow">Proof</p>
        <h2>Laravel projects we have shipped</h2>
        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @foreach ($work as $case)@include('site.partials.case-card', ['case' => $case])@endforeach
        </div>
        <p class="mt-10 max-w-3xl text-lg">We have also built the websites for <a href="/work/restromanage">RestroManage</a>, restaurant software sold in Australia and Germany, and its parent group <a href="/work/zaha-global">ZAHA Global</a>, which operates in Germany, Australia and Pakistan.</p>
        <p class="mt-6 max-w-3xl text-muted">Thinking about hiring offshore for the first time? Read our guide: <a href="/blog/hire-offshore-laravel-developer-australia">how to hire an offshore Laravel developer in Australia (and avoid common mistakes)</a>.</p>
    </div>
</section>

@include('site.partials.faq', ['faqs' => config('content.australia_faqs'), 'heading' => 'Questions from Australian teams', 'bg' => 'bg-cream'])

@include('site.partials.cta-band', ['where' => 'australia-band'])
@endsection
