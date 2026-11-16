@extends('site.layout')

@section('content')
<section class="dark relative overflow-hidden">
    <div class="grid-bg absolute inset-0" aria-hidden="true"></div>
    <div class="wrap relative pb-14 pt-8 sm:pb-16 sm:pt-10">
        @include('site.partials.breadcrumbs')
        <div class="mx-auto mt-10 max-w-3xl">
            <p class="eyebrow">Blog</p>
            <h1 class="!text-[clamp(1.9rem,1.3rem+2.4vw,3rem)]">{{ $post['h1'] }}</h1>
            <p class="mt-6 text-white/65">By <a href="/about">{{ $post['author'] }}</a> · <time datetime="{{ $post['date'] }}">{{ \Illuminate\Support\Carbon::parse($post['date'])->format('j F Y') }}</time></p>
        </div>
    </div>
</section>

<article class="section !pt-12">
    <div class="wrap">
        <div class="article mx-auto max-w-3xl">
            @include('site.blog.posts.'.$post['slug'])
        </div>

        <aside class="mx-auto mt-14 max-w-3xl rounded-2xl bg-ink p-7 text-white/80 sm:p-9">
            <h2 class="!text-2xl !text-white">Want to talk it through?</h2>
            <p class="mt-3">Book a free 15-minute call with {{ $post['author'] }}. No sales pitch, just an honest opinion on your project.</p>
            @include('site.partials.cta-buttons', ['class' => 'mt-6 [&_.btn-line]:!border-white/25 [&_.btn-line]:!bg-transparent [&_.btn-line]:!text-white [&_.link-arrow]:!text-white', 'where' => 'post'])
        </aside>
    </div>
</article>

<section class="section bg-cream">
    <div class="wrap">
        <h2>Related services</h2>
        <div class="mt-8 grid gap-6 md:grid-cols-2">
            @foreach ($services as $service)@include('site.partials.service-card', ['service' => $service])@endforeach
        </div>
        <h2 class="mt-16">More articles</h2>
        <div class="mt-8 grid gap-6 md:grid-cols-2">
            @foreach ($others as $other)@include('site.partials.post-card', ['post' => $other])@endforeach
        </div>
    </div>
</section>
@endsection
