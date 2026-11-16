{{-- Hidden until real testimonials are added in config/testimonials.php. Never add made-up reviews. --}}
@php $testimonials = \App\Support\Site::testimonials(); @endphp
@if (count($testimonials))
<section class="section bg-cream" aria-labelledby="testimonials-title">
    <div class="wrap">
        <p class="eyebrow">Clients</p>
        <h2 id="testimonials-title">What clients say</h2>
        <div class="mt-10 grid gap-6 md:grid-cols-2">
            @foreach ($testimonials as $t)
                <figure class="card">
                    <blockquote class="font-serif text-lg italic text-ink">“{{ $t['quote'] }}”</blockquote>
                    <figcaption class="mt-5 text-sm"><span class="font-semibold text-ink">{{ $t['name'] }}</span>@if (! empty($t['role'])), {{ $t['role'] }}@endif @if (! empty($t['country']))· {{ $t['country'] }}@endif</figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>
@endif
