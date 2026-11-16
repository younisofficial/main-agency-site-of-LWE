@extends('site.layout')

@section('content')
@include('site.partials.page-hero', [
    'eyebrow' => 'Services',
    'h1' => 'Web app, Laravel, CRM and AI development <span class="accent">for growing teams</span>',
    'lead' => 'We keep our list short so we can be genuinely good at it. Every service below is backed by work we have built and run in production.',
])

<section class="section">
    <div class="wrap grid gap-6">
        @foreach ($services as $i => $service)
            <article class="card card-hover grid gap-6 md:grid-cols-[auto_1fr_auto] md:items-center">
                <span class="icon-tile">@include('site.partials.icon', ['name' => $service['icon']])</span>
                <div>
                    <h2 class="!text-2xl"><a href="/services/{{ $service['slug'] }}" class="stretched text-ink no-underline">{{ $service['name'] }}</a></h2>
                    <p class="mt-2 max-w-2xl text-muted">{{ $service['lead'] }}</p>
                </div>
                <span class="link-arrow" aria-hidden="true">Details</span>
            </article>
        @endforeach
    </div>
</section>

<section class="section bg-cream">
    <div class="wrap">
        <p class="eyebrow">How we work</p>
        <h2>Same process, whatever we build</h2>
        <div class="mt-10">@include('site.partials.process')</div>
        <p class="mt-10"><a href="/pricing" class="link-arrow">Pricing and engagement models</a></p>
    </div>
</section>

@include('site.partials.cta-band', ['where' => 'services-band'])
@endsection
