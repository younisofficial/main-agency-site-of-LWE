<section class="dark relative overflow-hidden">
    <div class="grid-bg absolute inset-0 opacity-60" aria-hidden="true"></div>
    <div class="wrap relative py-16 sm:py-20">
        <div class="max-w-3xl">
            <h2>{!! $heading ?? 'Tell us what you’re building. <span class="accent">We’ll tell you honestly</span> if we’re the right fit.' !!}</h2>
            <p class="lead mt-5">{{ $text ?? 'A free 15-minute call with the developer who would do the work. No sales script, no pressure.' }}</p>
            @include('site.partials.cta-buttons', ['class' => 'mt-8', 'where' => $where ?? 'band'])
        </div>
    </div>
</section>
