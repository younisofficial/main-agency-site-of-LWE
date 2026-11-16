@extends('site.layout')

@section('content')
@include('site.partials.page-hero', [
    'eyebrow' => 'About us',
    'h1' => 'A small Laravel studio in Pakistan, <span class="accent">working worldwide</span>',
    'lead' => 'GrowmioTech is a small web development agency in Multan, Pakistan. We build custom web apps, CRMs and Laravel systems for businesses and agencies in the UAE and Australia.',
])

<section class="section">
    <div class="wrap grid gap-14 lg:grid-cols-[1.6fr_1fr]">
        <div class="space-y-5 text-lg">
            <h2>Our story</h2>
            <p>GrowmioTech started the way a lot of small agencies do: building websites for local businesses in Pakistan. Over time the work moved from websites to the systems behind them, and that turned out to be what we enjoy most.</p>
            <p>The clearest example is WaFlow Hub. An education team was handling a lot of conversations on WhatsApp across more than 15 numbers, so we built them one inbox, in Laravel and Vue with a Node.js gateway. It added broadcasts with seen tracking, AI-drafted replies the team approves, and a list of people who haven’t replied yet. It is in daily use today.</p>
            <p>Along the way we built a Laravel e-commerce store, <a href="/work/onetechsmart">OneTechSmart</a>, and an <a href="/work/academy-lms">LMS and admin panels</a> that an online academy runs on every day. Those projects are why we now focus on custom web apps, Laravel, CRM and WhatsApp automation, and AI features, and why we work with clients well beyond Pakistan.</p>
            <p>We are honest about our size. We are not a 200-person firm and we don’t pretend to be. What you get instead is Muhammad Younis, a Laravel developer with 3 years of experience, on every call, and a studio small enough to care about every project it takes on.</p>
        </div>
        <aside class="card h-max bg-cream">
            <h2 class="!text-xl">At a glance</h2>
            <dl class="mt-5 space-y-4">
                <div><dt class="text-sm text-muted">Based in</dt><dd class="font-semibold text-ink">Multan, Pakistan</dd></div>
                <div><dt class="text-sm text-muted">Clients in</dt><dd class="font-semibold text-ink"><a href="/uae">UAE</a> and <a href="/australia">Australia</a></dd></div>
                <div><dt class="text-sm text-muted">Main stack</dt><dd class="font-semibold text-ink">Laravel, PHP 8, MySQL, Vue.js, Node.js</dd></div>
                <div><dt class="text-sm text-muted">Working hours</dt><dd class="font-semibold text-ink">{{ config('agency.hours_international') }}</dd></div>
            </dl>
        </aside>
    </div>
</section>

<section class="section bg-cream">
    <div class="wrap">
        <p class="eyebrow">Who you’ll work with</p>
        <h2>The developer behind GrowmioTech</h2>
        <div class="mt-10">@include('site.partials.team')</div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <p class="eyebrow">Values</p>
        <h2>How we like to work</h2>
        <div class="mt-10 grid gap-6 md:grid-cols-2">
            <article class="card"><h3>Say what we’ll do, then do it</h3><p class="mt-2 text-muted">Written scope, realistic dates, and an early warning when something changes. We would rather lose a project than win it with a promise we can’t keep.</p></article>
            <article class="card"><h3>Show the work, every week</h3><p class="mt-2 text-muted">Weekly demos of working software. Not screenshots, not “90% done”.</p></article>
            <article class="card"><h3>You own everything</h3><p class="mt-2 text-muted">Your repository, your server, your accounts. Full ownership of the code transfers on payment, with no lock-in.</p></article>
            <article class="card"><h3>Write code the next developer can read</h3><p class="mt-2 text-muted">Clear structure, sensible names and notes on how to run it. Whoever works on it after us should thank us, not curse us.</p></article>
        </div>
    </div>
</section>

<section class="border-y border-line bg-cream py-12">
    <div class="wrap flex flex-col gap-6 lg:flex-row lg:items-center lg:gap-12">
        <h2 class="shrink-0 !text-xl">Our stack</h2>
        @include('site.partials.stack')
    </div>
</section>

@include('site.partials.cta-band', ['where' => 'about-band', 'heading' => 'Want to meet the team? <span class="accent">Book a short call.</span>'])
@endsection
