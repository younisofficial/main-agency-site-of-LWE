@php use App\Support\Site; @endphp
<footer class="dark border-t border-white/10">
    <div class="wrap grid gap-12 py-16 md:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_1fr]">
        <div>
            <a href="/" class="inline-block no-underline"><img src="/images/growmiotech-logo-white.svg" alt="{{ config('agency.name') }}" width="186" height="40" class="h-10 w-auto" loading="lazy"></a>
            <p class="mt-5 max-w-xs text-white/70">Laravel and custom web app development. {{ config('agency.location_line') }}</p>
            <ul class="mt-6 space-y-2 text-white/80">
                <li><a href="mailto:{{ Site::email() }}">{{ Site::email() }}</a></li>
                <li><a href="{{ Site::whatsappUrl() }}" target="_blank" rel="noopener">WhatsApp {{ config('agency.phone_international') }}</a></li>
                <li class="text-sm text-white/60">{{ config('agency.hours_international') }}</li>
            </ul>
            @php $social = array_filter(config('agency.social', [])); $labels = ['linkedin_company' => 'LinkedIn', 'clutch' => 'Clutch', 'github' => 'GitHub']; @endphp
            @if ($social)
                <ul class="mt-5 flex flex-wrap gap-2">
                    @foreach ($social as $key => $url)<li><a href="{{ $url }}" class="chip !no-underline" target="_blank" rel="noopener me">{{ $labels[$key] ?? ucfirst($key) }}</a></li>@endforeach
                </ul>
            @endif
        </div>

        <div>
            <h2 class="text-base font-semibold text-gold-light">Services</h2>
            <ul class="mt-4 space-y-2.5 text-[0.95rem]">
                @foreach (config('content.services') as $s)
                    <li><a href="/services/{{ $s['slug'] }}" class="!text-white/75 no-underline hover:!text-gold-light">{{ $s['name'] }}</a></li>
                @endforeach
            </ul>
        </div>

        <div>
            <h2 class="text-base font-semibold text-gold-light">Work</h2>
            <ul class="mt-4 space-y-2.5 text-[0.95rem]">
                @foreach (config('content.work') as $w)
                    <li><a href="/work/{{ $w['slug'] }}" class="!text-white/75 no-underline hover:!text-gold-light">{{ $w['name'] }}</a></li>
                @endforeach
                <li><a href="/work" class="!text-white/75 no-underline hover:!text-gold-light">All case studies</a></li>
            </ul>
            <h2 class="mt-8 text-base font-semibold text-gold-light">Where we work</h2>
            <ul class="mt-4 space-y-2.5 text-[0.95rem]">
                <li><a href="/uae" class="!text-white/75 no-underline hover:!text-gold-light">UAE &amp; Dubai</a></li>
                <li><a href="/australia" class="!text-white/75 no-underline hover:!text-gold-light">Australia</a></li>
            </ul>
        </div>

        <div>
            <h2 class="text-base font-semibold text-gold-light">Company</h2>
            <ul class="mt-4 space-y-2.5 text-[0.95rem]">
                <li><a href="/hire-laravel-developer" class="!text-white/75 no-underline hover:!text-gold-light">Hire a Laravel developer</a></li>
                <li><a href="/about" class="!text-white/75 no-underline hover:!text-gold-light">About us</a></li>
                <li><a href="/pricing" class="!text-white/75 no-underline hover:!text-gold-light">Pricing &amp; how we work</a></li>
                <li><a href="/blog" class="!text-white/75 no-underline hover:!text-gold-light">Blog</a></li>
                <li><a href="/contact" class="!text-white/75 no-underline hover:!text-gold-light">Contact</a></li>
                <li><a href="/book-a-call" class="!text-white/75 no-underline hover:!text-gold-light">Schedule a meeting</a></li>
            </ul>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="wrap flex flex-col gap-3 py-6 text-sm text-white/55 sm:flex-row sm:items-center sm:justify-between">
            <p>© {{ date('Y') }} {{ config('agency.name') }}. {{ config('agency.location_line') }}</p>
            <div class="flex gap-5"><a href="/privacy-policy" class="!text-white/60 no-underline hover:!text-gold-light">Privacy policy</a><a href="/sitemap.xml" class="!text-white/60 no-underline hover:!text-gold-light">Sitemap</a></div>
        </div>
    </div>
</footer>
