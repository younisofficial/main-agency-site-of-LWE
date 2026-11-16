<article class="card card-hover flex flex-col">
    <p class="text-sm text-muted"><time datetime="{{ $post['date'] }}">{{ \Illuminate\Support\Carbon::parse($post['date'])->format('j F Y') }}</time></p>
    <h3 class="mt-2 text-xl"><a href="/blog/{{ $post['slug'] }}" class="stretched text-ink no-underline">{{ $post['h1'] }}</a></h3>
    <p class="mt-3 flex-1 text-muted">{{ $post['excerpt'] }}</p>
    <span class="link-arrow mt-5 text-sm" aria-hidden="true">Read the article</span>
</article>
