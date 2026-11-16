@if (! empty($seo['breadcrumbs']))
<nav aria-label="Breadcrumb">
    <ol class="crumbs">
        <li><a href="/">Home</a></li>
        @foreach ($seo['breadcrumbs'] as $i => [$name, $path])
            @if ($loop->last)
                <li><span aria-current="page" class="text-white/85">{{ \Illuminate\Support\Str::limit($name, 60) }}</span></li>
            @else
                <li><a href="{{ $path }}">{{ $name }}</a></li>
            @endif
        @endforeach
    </ol>
</nav>
@endif
