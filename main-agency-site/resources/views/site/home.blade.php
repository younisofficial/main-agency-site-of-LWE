@extends('site.layout')
@php use App\Support\Site; @endphp

@section('content')
{{-- HERO --}}
<section class="dark relative overflow-hidden">
    <div class="grid-bg absolute inset-0" aria-hidden="true"></div>
    <div class="absolute -left-40 top-20 size-[34rem] rounded-full bg-gold/10 blur-3xl" aria-hidden="true"></div>
    <div class="wrap relative grid items-center gap-14 py-16 sm:py-24 lg:grid-cols-[1.25fr_1fr]">
        <div>
            <p class="eyebrow">{{ config('agency.location_line') }}</p>
            <h1>Laravel and custom web apps, built by the developer <span class="accent">you actually talk to.</span></h1>
            <p class="lead mt-6">GrowmioTech is a small Laravel studio led by developer Muhammad Younis, building CRMs, SaaS products, WhatsApp automation and white-label Laravel work for businesses and agencies in the <a href="/uae">UAE</a> and <a href="/australia">Australia</a>.</p>
            @include('site.partials.cta-buttons', ['class' => 'mt-9', 'where' => 'hero'])
        </div>

        <aside class="card !bg-ink-2 !p-0" aria-labelledby="proof-title">
            <div class="flex items-center gap-2 border-b border-white/10 px-6 py-4">
                <span class="size-2.5 rounded-full bg-gold" aria-hidden="true"></span>
                <h2 id="proof-title" class="!text-base font-semibold !text-white">Running in production today</h2>
            </div>
            <ul class="divide-y divide-white/10">
                <li class="px-6 py-5">
                    <p class="text-sm text-white/55">WaFlow Hub · Laravel + Vue + Node.js</p>
                    <p class="mt-1 text-white"><span class="text-2xl font-semibold text-gold-light">15+</span> WhatsApp numbers in one inbox, used daily</p>
                    <a href="/work/waflow-hub" class="mt-2 inline-block text-sm">Case study</a>
                </li>
                <li class="px-6 py-5">
                    <p class="text-sm text-white/55">OneTechSmart · Laravel</p>
                    <p class="mt-1 text-white">Live e-commerce store with cart, checkout and orders</p>
                    <a href="/work/onetechsmart" class="mt-2 inline-block text-sm">Case study</a>
                </li>
                <li class="px-6 py-5">
                    <p class="text-sm text-white/55">International websites</p>
                    <p class="mt-1 text-white">Live for companies in the <span class="font-semibold text-gold-light">USA, Germany &amp; Australia</span></p>
                    <a href="/work" class="mt-2 inline-block text-sm">See the projects</a>
                </li>
                <li class="px-6 py-5">
                    <p class="text-sm text-white/55">Academy LMS · Laravel</p>
                    <p class="mt-1 text-white">Students, courses, tasks and payments, run every day</p>
                    <a href="/work/academy-lms" class="mt-2 inline-block text-sm">Case study</a>
                </li>
            </ul>
        </aside>
    </div>

    <div class="relative border-t border-white/10">
        <ul class="wrap grid gap-x-8 gap-y-3 py-6 text-[0.95rem] text-white/75 sm:grid-cols-2 lg:grid-cols-4">
            <li class="flex items-center gap-2.5">@include('site.partials.icon', ['name' => 'clock', 'class' => 'size-5 text-gold']) 1 hour ahead of Dubai</li>
            <li class="flex items-center gap-2.5">@include('site.partials.icon', ['name' => 'globe', 'class' => 'size-5 text-gold']) Overlaps Australian afternoons</li>
            <li class="flex items-center gap-2.5">@include('site.partials.icon', ['name' => 'shield', 'class' => 'size-5 text-gold']) NDA on request</li>
            <li class="flex items-center gap-2.5">@include('site.partials.icon', ['name' => 'key', 'class' => 'size-5 text-gold']) You own the code</li>
        </ul>
    </div>
</section>

{{-- SERVICES --}}
<section class="section" aria-labelledby="services-title">
    <div class="wrap">
        <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
            <div>
                <p class="eyebrow">What we do</p>
                <h2 id="services-title" class="max-w-2xl">A short list of services, <span class="accent">done properly</span></h2>
            </div>
            <a href="/services" class="link-arrow">All services</a>
        </div>
        <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($services as $service)
                @include('site.partials.service-card', ['service' => $service])
            @endforeach
            <article class="dark card flex flex-col gap-5 !border-ink !bg-ink sm:col-span-2 lg:col-span-3 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h3 class="!text-white">Not sure which one you need?</h3>
                    <p class="mt-2 text-white/80">Describe the problem. We’ll tell you what we would build, or if you don’t need custom software at all.</p>
                </div>
                <a href="{{ Site::bookingUrl() }}" class="btn btn-gold btn-sm shrink-0 self-start lg:self-center" data-cta="services-book" @if (Site::bookingIsExternal()) target="_blank" rel="noopener" @endif>Book a free 15-min call</a>
            </article>
        </div>
    </div>
</section>

{{-- CASE STUDIES --}}
<section class="section bg-cream" aria-labelledby="work-title">
    <div class="wrap">
        <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
            <div>
                <p class="eyebrow">Our work</p>
                <h2 id="work-title" class="max-w-2xl">Real projects people use every day</h2>
                <p class="lead mt-4">No mock-ups or borrowed logos. Real systems, including websites for companies in the USA, Germany and Australia.</p>
            </div>
            <a href="/work" class="link-arrow shrink-0">All case studies</a>
        </div>
        <div class="mt-12 grid gap-6 md:grid-cols-3">
            @foreach ($work as $case)
                @include('site.partials.case-card', ['case' => $case])
            @endforeach
        </div>
        <div class="mt-10 rounded-2xl border border-line bg-white p-6 sm:p-7">
            <p class="font-semibold text-ink">Also built by us</p>
            <ul class="mt-4 flex flex-wrap gap-2.5">
                @foreach (config('content.projects') as $p)
                    <li><a href="/work/{{ $p['slug'] }}" class="chip !no-underline hover:!border-gold">{{ $p['name'] }} <span class="ml-1.5 text-muted">· {{ $p['market'] }}</span></a></li>
                @endforeach
            </ul>
        </div>
    </div>
</section>

{{-- TWO AUDIENCES --}}
<section class="section" aria-labelledby="who-title">
    <div class="wrap">
        <p class="eyebrow">Who we work with</p>
        <h2 id="who-title" class="max-w-3xl">Built for two kinds of clients</h2>
        <div class="mt-12 grid gap-6 lg:grid-cols-2">
            <article class="card">
                <span class="icon-tile">@include('site.partials.icon', ['name' => 'app'])</span>
                <h3 class="mt-5 text-2xl">Small and medium businesses</h3>
                <p class="mt-3 text-muted">You need a custom web app, a CRM, an online store or some automation, and you want to deal with the person who builds it.</p>
                <ul class="check-list mt-5 space-y-2.5">
                    <li>Replace spreadsheets and scattered chats with one system</li>
                    <li>A WhatsApp CRM your whole sales team can use</li>
                    <li>A fixed quote before any work starts</li>
                </ul>
                <div class="mt-6 flex flex-wrap gap-x-6 gap-y-2">
                    <a href="/services/custom-web-app-development" class="link-arrow">Custom web apps</a>
                    <a href="/services/crm-whatsapp-automation" class="link-arrow">CRM &amp; WhatsApp</a>
                </div>
            </article>
            <article class="card !border-ink !bg-ink text-white/80">
                <span class="icon-tile !bg-gold !text-ink">@include('site.partials.icon', ['name' => 'layers'])</span>
                <h3 class="mt-5 text-2xl !text-white">Web and digital agencies</h3>
                <p class="mt-3">Your team is full and a client wants a Laravel build. We work under your brand as your overflow Laravel developers.</p>
                <ul class="check-list mt-5 space-y-2.5">
                    <li>White-label: your brand, your client, your process</li>
                    <li>NDA signed before you share details</li>
                    <li>One project, or a dedicated developer each month</li>
                </ul>
                <div class="mt-6"><a href="/services/white-label-laravel-development" class="link-arrow !text-white">White-label Laravel for agencies</a></div>
            </article>
        </div>
    </div>
</section>

{{-- WHY US: honest comparison --}}
<section class="section bg-cream" aria-labelledby="compare-title">
    <div class="wrap">
        <p class="eyebrow">Why GrowmioTech</p>
        <h2 id="compare-title" class="max-w-3xl">How we compare to the other ways of getting Laravel work done</h2>
        <p class="lead mt-4">Every option can work. Here are the honest trade-offs.</p>
        <div class="mt-10">@include('site.partials.compare')</div>
        <h3 class="mt-14 !text-2xl">Not ready for a big project? Start small.</h3>
        <div class="mt-6">@include('site.partials.start-small')</div>
        <p class="mt-8"><a href="/hire-laravel-developer" class="link-arrow">Hire a remote Laravel developer</a></p>
    </div>
</section>

{{-- HOW WE WORK --}}
<section class="section" aria-labelledby="how-title" id="how-we-work">
    <div class="wrap">
        <p class="eyebrow">How we work</p>
        <h2 id="how-title" class="max-w-2xl">From first call to launch, <span class="accent">no surprises</span></h2>
        <div class="mt-12">@include('site.partials.process')</div>
        <div class="mt-14 border-t border-line pt-10">@include('site.partials.promises')</div>
    </div>
</section>

{{-- ENGAGEMENT MODELS --}}
<section class="section bg-cream" aria-labelledby="models-title">
    <div class="wrap">
        <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
            <div>
                <p class="eyebrow">Ways to work together</p>
                <h2 id="models-title">Fixed price, hourly or monthly</h2>
                <p class="lead mt-4">Pick what suits the work. Many clients start with a small fixed-price job and move to monthly later.</p>
            </div>
            <a href="/pricing" class="link-arrow shrink-0">Pricing &amp; how we work</a>
        </div>
        <div class="mt-12">@include('site.partials.engagements')</div>
        @include('site.partials.cta-buttons', ['class' => 'mt-10', 'where' => 'models'])
    </div>
</section>

{{-- STACK --}}
<section class="border-y border-line bg-cream py-12" aria-labelledby="stack-title">
    <div class="wrap flex flex-col gap-6 lg:flex-row lg:items-center lg:gap-12">
        <h2 id="stack-title" class="shrink-0 !text-xl">What we build with</h2>
        @include('site.partials.stack')
    </div>
</section>

@include('site.partials.testimonials')

{{-- WHO YOU'LL WORK WITH --}}
<section class="section" aria-labelledby="team-title">
    <div class="wrap grid gap-10 lg:grid-cols-[1fr_1.7fr] lg:items-center">
        <div>
            <p class="eyebrow">Who you’ll work with</p>
            <h2 id="team-title">Talk to the developer, <span class="accent">not a salesperson</span></h2>
            <p class="mt-4 text-muted">No hand-offs from sales to a project manager to a developer you never meet. The person on your first call is the person who plans and builds your project.</p>
            <a href="/about" class="link-arrow mt-6">About GrowmioTech</a>
        </div>
        @include('site.partials.team')
    </div>
</section>

@include('site.partials.faq', ['faqs' => config('content.home_faqs'), 'bg' => 'bg-cream'])

{{-- BLOG --}}
<section class="section" aria-labelledby="blog-title">
    <div class="wrap">
        <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
            <div>
                <p class="eyebrow">From the blog</p>
                <h2 id="blog-title">Practical notes for teams hiring developers</h2>
            </div>
            <a href="/blog" class="link-arrow shrink-0">All articles</a>
        </div>
        <div class="mt-12 grid gap-6 md:grid-cols-3">
            @foreach ($posts as $post)
                @include('site.partials.post-card', ['post' => $post])
            @endforeach
        </div>
    </div>
</section>

@include('site.partials.cta-band', ['where' => 'home-band'])
@endsection
