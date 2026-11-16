@extends('site.layout')
@php use App\Support\Site; @endphp

@section('content')
@include('site.partials.page-hero', [
    'eyebrow' => 'Project · '.$project['market'],
    'h1' => e($project['name']).': <span class="accent">'.e(\Illuminate\Support\Str::lcfirst($project['type'])).'</span>',
    'lead' => $project['summary'],
    'buttons' => false,
])

<div class="bg-ink">
    <div class="wrap">
        <figure class="overflow-hidden rounded-t-2xl border border-b-0 border-white/10">
            <div class="aspect-[2/1]">@include('site.partials.cover', ['case' => $project, 'eager' => true])</div>
        </figure>
    </div>
</div>

<section class="section !pt-14">
    <div class="wrap grid gap-14 lg:grid-cols-[1.7fr_1fr]">
        <div class="space-y-12">
            <div>
                <h2>About the project</h2>
                <div class="mt-5 space-y-5 text-lg">@foreach ($project['about'] as $p)<p>{{ $p }}</p>@endforeach</div>
            </div>
            <div>
                <h2>What we built</h2>
                <ul class="check-list mt-6 space-y-3 text-lg">
                    @foreach ($project['built'] as $item)<li>{{ $item }}</li>@endforeach
                </ul>
            </div>
            @if (count($project['stack']))
                <div>
                    <h2>Tech stack</h2>
                    <div class="mt-6">@include('site.partials.stack', ['items' => $project['stack']])</div>
                </div>
            @endif
            @if ($project['url'])
                <p><a href="{{ $project['url'] }}" target="_blank" rel="noopener" class="btn btn-line">See it live: {{ parse_url($project['url'], PHP_URL_HOST) }} @include('site.partials.icon', ['name' => 'external', 'class' => 'size-4'])</a></p>
            @endif
        </div>

        <aside class="space-y-6 lg:sticky lg:top-24 lg:h-max">
            <div class="card bg-cream">
                <h2 class="!text-xl">Need something similar?</h2>
                <p class="mt-3 text-muted">Tell us what you need. You’ll talk to the developer who built this.</p>
                <a href="{{ Site::bookingUrl() }}" class="btn btn-gold mt-5 w-full" data-cta="project-book" @if (Site::bookingIsExternal()) target="_blank" rel="noopener" @endif>Book a free 15-min call</a>
                <a href="{{ Site::whatsappUrl('Hi GrowmioTech, I saw the '.$project['name'].' project and would like something similar.') }}" class="btn btn-line mt-3 w-full" data-cta="project-whatsapp" target="_blank" rel="noopener">WhatsApp</a>
            </div>
            <div class="card">
                <h2 class="!text-xl">Related services</h2>
                <ul class="mt-4 space-y-2.5">
                    @foreach ($services as $s)<li><a href="/services/{{ $s['slug'] }}" class="link-arrow">{{ $s['name'] }}</a></li>@endforeach
                    <li><a href="/hire-laravel-developer" class="link-arrow">Hire a Laravel developer</a></li>
                </ul>
            </div>
        </aside>
    </div>
</section>

<section class="section bg-cream">
    <div class="wrap">
        <h2>In-depth case studies</h2>
        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @foreach ($cases as $case)@include('site.partials.case-card', ['case' => $case])@endforeach
        </div>
        <h2 class="mt-16">More projects</h2>
        <div class="mt-8 grid gap-6 md:grid-cols-3">
            @foreach ($others as $other)@include('site.partials.project-card', ['project' => $other])@endforeach
        </div>
    </div>
</section>

@include('site.partials.cta-band', ['where' => 'project-band'])
@endsection
