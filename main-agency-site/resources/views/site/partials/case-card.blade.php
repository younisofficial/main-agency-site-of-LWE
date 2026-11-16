<article class="card card-hover flex flex-col overflow-hidden !p-0">
    <div class="aspect-[2/1] overflow-hidden border-b border-line bg-ink">
        @include('site.partials.cover', ['case' => $case])
    </div>
    <div class="flex flex-1 flex-col p-6 sm:p-7">
        <p class="text-sm font-semibold uppercase tracking-wider text-gold-ink">{{ $case['type'] }}</p>
        <h3 class="mt-2 text-xl"><a href="/work/{{ $case['slug'] }}" class="stretched text-ink no-underline">{{ $case['name'] }}</a></h3>
        <p class="mt-2 flex-1 text-muted">{{ $case['summary'] }}</p>
        <span class="link-arrow mt-5 text-sm" aria-hidden="true">Read the case study</span>
    </div>
</article>
