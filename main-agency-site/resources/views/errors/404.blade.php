@php
    $seo = \App\Support\Seo::make([
        'title' => 'Page not found | GrowmioTech',
        'description' => 'This page does not exist. Find our services, case studies and contact details here.',
        'path' => '/'.ltrim(request()->path(), '/'),
        'noindex' => true,
    ]);
@endphp
@extends('site.layout')

@section('content')
<section class="dark relative overflow-hidden">
    <div class="grid-bg absolute inset-0" aria-hidden="true"></div>
    <div class="wrap relative py-24 sm:py-32">
        <p class="eyebrow">Error 404</p>
        <h1 class="max-w-3xl">This page doesn’t exist, <span class="accent">but we do.</span></h1>
        <p class="lead mt-6">The link may be old or mistyped. Here is where most people are heading:</p>
        <ul class="mt-10 grid max-w-3xl gap-3 sm:grid-cols-2">
            <li><a href="/" class="link-arrow">Home</a></li>
            <li><a href="/services" class="link-arrow">Services</a></li>
            <li><a href="/work" class="link-arrow">Case studies</a></li>
            <li><a href="/services/white-label-laravel-development" class="link-arrow">White-label for agencies</a></li>
            <li><a href="/blog" class="link-arrow">Blog</a></li>
            <li><a href="/contact" class="link-arrow">Contact</a></li>
            <li><a href="/hire-laravel-developer" class="link-arrow">Hire a Laravel developer</a></li>
        </ul>
    </div>
</section>
@endsection
