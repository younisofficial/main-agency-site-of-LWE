@php use App\Support\Site; @endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $seo['title'] }}</title>
    <meta name="description" content="{{ $seo['description'] }}">
    <meta name="robots" content="{{ $seo['noindex'] ? 'noindex, follow' : 'index, follow, max-image-preview:large, max-snippet:-1' }}">
    <link rel="canonical" href="{{ $seo['canonical'] }}">

    <meta property="og:type" content="{{ $seo['type'] }}">
    <meta property="og:site_name" content="{{ config('agency.name') }}">
    <meta property="og:locale" content="en_US">
    <meta property="og:title" content="{{ $seo['title'] }}">
    <meta property="og:description" content="{{ $seo['description'] }}">
    <meta property="og:url" content="{{ $seo['canonical'] }}">
    <meta property="og:image" content="{{ $seo['image'] }}">
    <meta property="og:image:alt" content="{{ $seo['image_alt'] }}">
@if ($seo['published'])
    <meta property="article:published_time" content="{{ $seo['published'] }}">
@endif
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seo['title'] }}">
    <meta name="twitter:description" content="{{ $seo['description'] }}">
    <meta name="twitter:image" content="{{ $seo['image'] }}">
    <meta name="twitter:image:alt" content="{{ $seo['image_alt'] }}">
@if ($gsc = Site::gscVerification())
    <meta name="google-site-verification" content="{{ $gsc }}">
@endif
    <meta name="theme-color" content="#15171C">

    <link rel="preload" href="/fonts/poppins-latin-400-normal.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/fonts/poppins-latin-700-normal.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="apple-touch-icon" href="/images/apple-touch-icon.png">
    @stack('head')
    @vite(['resources/css/site.css', 'resources/js/site.js'])
@if ($seo['jsonld'])
    <script type="application/ld+json">{!! json_encode($seo['jsonld'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endif
@if ($ga = Site::ga4Id())
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $ga }}"></script>
    <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','{{ $ga }}');</script>
@endif
</head>
<body>
    <a href="#main" class="sr-only z-50 rounded-lg bg-gold px-4 py-2 font-semibold text-ink focus:not-sr-only focus:fixed focus:left-4 focus:top-4">Skip to content</a>

    @include('site.partials.header')

    <main id="main">
        @yield('content')
    </main>

    @include('site.partials.footer')

    {{-- Click-to-WhatsApp and call booking, always in reach on phones --}}
    <div class="mobile-bar fixed inset-x-0 bottom-0 z-40 grid grid-cols-2 gap-2 border-t border-white/10 bg-ink/95 px-3 pt-2.5 backdrop-blur">
        <a href="{{ Site::whatsappUrl() }}" class="btn btn-wa btn-sm" data-cta="mobile-whatsapp" target="_blank" rel="noopener">@include('site.partials.icon', ['name' => 'whatsapp', 'class' => 'size-5']) WhatsApp</a>
        <a href="{{ Site::bookingUrl() }}" class="btn btn-gold btn-sm" data-cta="mobile-book" @if (Site::bookingIsExternal()) target="_blank" rel="noopener" @endif>Book a free call</a>
    </div>
</body>
</html>
