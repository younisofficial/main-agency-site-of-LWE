<article class="card card-hover flex flex-col overflow-hidden !p-0">
    <div class="aspect-[2/1] overflow-hidden border-b border-line bg-ink">@include('site.partials.cover', ['case' => $project])</div>
    <div class="flex flex-1 flex-col p-6">
        <p class="text-sm font-semibold uppercase tracking-wider text-gold-ink">{{ $project['market'] }}</p>
        <h3 class="mt-2"><a href="/work/{{ $project['slug'] }}" class="stretched text-ink no-underline">{{ $project['name'] }}</a></h3>
        <p class="mt-2 flex-1 text-[0.95rem] text-muted">{{ $project['summary'] }}</p>
        <span class="link-arrow mt-4 text-sm" aria-hidden="true">View project</span>
    </div>
</article>
