<section class="section {{ $bg ?? '' }}" id="faq">
    <div class="wrap grid gap-10 lg:grid-cols-[1fr_1.6fr]">
        <div>
            <p class="eyebrow">FAQ</p>
            <h2>{{ $heading ?? 'Questions people ask us' }}</h2>
            <p class="mt-4 text-muted">Something else on your mind? <a href="/contact">Ask us directly</a>.</p>
        </div>
        <div class="faq">
            @foreach ($faqs as [$q, $a])
                <details @if ($loop->first) open @endif>
                    <summary>{{ $q }}</summary>
                    <p>{{ $a }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>
