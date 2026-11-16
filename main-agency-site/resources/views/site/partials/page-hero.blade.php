<section class="dark relative overflow-hidden">
    <div class="grid-bg absolute inset-0" aria-hidden="true"></div>
    <div class="absolute -right-40 -top-40 size-[30rem] rounded-full bg-gold/10 blur-3xl" aria-hidden="true"></div>
    <div class="wrap relative pb-14 pt-8 sm:pb-20 sm:pt-10">
        @include('site.partials.breadcrumbs')
        @isset($eyebrow)<p class="eyebrow mt-10">{{ $eyebrow }}</p>@endisset
        <h1 class="{{ isset($eyebrow) ? '' : 'mt-10' }} max-w-4xl">{!! $h1 !!}</h1>
        @isset($lead)<p class="lead mt-6">{{ $lead }}</p>@endisset
        @if ($buttons ?? true)
            @include('site.partials.cta-buttons', ['class' => 'mt-9', 'where' => 'hero'])
        @endif
    </div>
</section>
