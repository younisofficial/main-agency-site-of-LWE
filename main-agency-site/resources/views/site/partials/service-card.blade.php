<article class="card card-hover flex flex-col">
    <span class="icon-tile">@include('site.partials.icon', ['name' => $service['icon']])</span>
    <h3 class="mt-5"><a href="/services/{{ $service['slug'] }}" class="stretched text-ink no-underline">{{ $service['name'] }}</a></h3>
    <p class="mt-2 flex-1 text-muted">{{ $service['short'] }}</p>
    <span class="link-arrow mt-5 text-sm" aria-hidden="true">Learn more</span>
</article>
