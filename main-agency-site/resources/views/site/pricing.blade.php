@extends('site.layout')

@section('content')
@include('site.partials.page-hero', [
    'eyebrow' => 'Pricing & how we work',
    'h1' => 'Three ways to work with us, <span class="accent">one honest process</span>',
    'lead' => 'Fixed price when the scope is clear, hourly for smaller jobs, or a dedicated developer each month. Whichever you choose, you get a written quote before any work starts.',
])

<section class="section">
    <div class="wrap">
        <h2>Engagement models</h2>
        <p class="lead mt-4">Exact prices depend on scope. After a short call we send a written quote you can compare.</p>
        <div class="mt-10">@include('site.partials.engagements')</div>
        @include('site.partials.cta-buttons', ['class' => 'mt-10', 'where' => 'pricing', 'label' => 'Book a free 15-min call for a quote'])
    </div>
</section>

<section class="section bg-cream" id="how-we-work">
    <div class="wrap">
        <p class="eyebrow">How we work</p>
        <h2>Step by step</h2>
        <div class="mt-10">@include('site.partials.process')</div>
        <div class="mt-14 grid gap-10 lg:grid-cols-2">
            <div>
                <h3 class="!text-2xl">What you can count on</h3>
                <div class="mt-6">@include('site.partials.promises')</div>
            </div>
            <div class="card">
                <h3 class="!text-2xl">Which model should I choose?</h3>
                <ul class="mt-5 space-y-4 text-[0.98rem]">
                    <li><strong class="text-ink">You know what you want built</strong> → fixed price. You get a firm number and a clear scope.</li>
                    <li><strong class="text-ink">You have a list of fixes or small features</strong> → hourly. Quick to start, no long commitment.</li>
                    <li><strong class="text-ink">You have ongoing product work, or you are an agency with steady Laravel work</strong> → a dedicated developer, monthly.</li>
                </ul>
                <p class="mt-6 text-muted">Agencies: all three work <a href="/services/white-label-laravel-development">white-label</a>.</p>
            </div>
        </div>
    </div>
</section>

@include('site.partials.faq', ['faqs' => config('content.pricing_faqs'), 'heading' => 'Pricing questions'])

@include('site.partials.cta-band', ['where' => 'pricing-band'])
@endsection
