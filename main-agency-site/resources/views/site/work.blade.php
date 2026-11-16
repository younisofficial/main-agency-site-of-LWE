@extends('site.layout')

@section('content')
@include('site.partials.page-hero', [
    'eyebrow' => 'Case studies',
    'h1' => 'Our work: <span class="accent">real projects</span>, most of them live',
    'lead' => 'In-depth case studies, our own SaaS products, and websites for companies in the USA, Germany and Australia. Every project is real and most are live. No invented numbers.',
])

<section class="section">
    <div class="wrap grid gap-10">
        @foreach ($work as $i => $case)
            <article class="card card-hover grid overflow-hidden !p-0 lg:grid-cols-2">
                <div class="aspect-[2/1] bg-ink lg:aspect-auto {{ $i % 2 ? 'lg:order-2' : '' }}">@include('site.partials.cover', ['case' => $case, 'eager' => $i === 0])</div>
                <div class="flex flex-col justify-center p-7 sm:p-10">
                    <p class="text-sm font-semibold uppercase tracking-wider text-gold-ink">{{ $case['type'] }}</p>
                    <h2 class="mt-2 !text-3xl"><a href="/work/{{ $case['slug'] }}" class="stretched text-ink no-underline">{{ $case['name'] }}</a></h2>
                    <p class="mt-4 text-muted">{{ $case['summary'] }}</p>
                    <div class="mt-5">@include('site.partials.stack', ['items' => array_slice($case['stack'], 0, 5)])</div>
                    <span class="link-arrow mt-6" aria-hidden="true">Read the case study</span>
                </div>
            </article>
        @endforeach
    </div>
</section>

<section class="section bg-cream" aria-labelledby="more-title">
    <div class="wrap">
        <p class="eyebrow">More projects</p>
        <h2 id="more-title">Products and websites we have built</h2>
        <p class="lead mt-4">From a US wholesale distributor and restaurant software sold in Germany and Australia to our own SaaS products.</p>
        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($projects as $project)@include('site.partials.project-card', ['project' => $project])@endforeach
        </div>
    </div>
</section>

@include('site.partials.testimonials')

@include('site.partials.cta-band', [
    'heading' => 'Need something like this? <span class="accent">Let’s talk it through.</span>',
    'where' => 'work-band',
])
@endsection
