<ol class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
    @foreach (config('content.process') as $i => [$step, $text])
        <li class="card">
            <span class="font-serif text-4xl italic text-gold-ink">0{{ $i + 1 }}</span>
            <h3 class="mt-3">{{ $step }}</h3>
            <p class="mt-2 text-muted">{{ $text }}</p>
        </li>
    @endforeach
</ol>
