<ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    @foreach (config('content.promises') as $i => [$title, $text])
        <li class="flex gap-4">
            <span class="icon-tile size-11">@include('site.partials.icon', ['name' => ['eye', 'shield', 'key', 'user'][$i] ?? 'shield', 'class' => 'size-5'])</span>
            <div><p class="font-semibold text-ink">{{ $title }}</p><p class="mt-1 text-[0.95rem] text-muted">{{ $text }}</p></div>
        </li>
    @endforeach
</ul>
