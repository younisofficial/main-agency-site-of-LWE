@php
    use App\Support\Site;
    $nav = [
        ['Services', '/services'],
        ['Hire a developer', '/hire-laravel-developer'],
        ['For agencies', '/services/white-label-laravel-development'],
        ['Work', '/work'],
        ['Pricing', '/pricing'],
        ['About', '/about'],
        ['Blog', '/blog'],
    ];
    $current = '/'.ltrim(request()->path(), '/');
@endphp
<header class="site-header sticky top-0 z-40 border-b border-white/10 bg-ink/95 backdrop-blur transition-shadow">
    <div class="wrap flex h-[4.25rem] items-center justify-between gap-6">
        <a href="/" class="shrink-0 no-underline" aria-label="{{ config('agency.name') }} home">
            <img src="/images/growmiotech-logo-white.svg" alt="{{ config('agency.name') }}" width="186" height="40" class="h-9 w-auto sm:h-10">
        </a>

        <nav aria-label="Main" class="hidden xl:block">
            <ul class="flex items-center gap-1">
                @foreach ($nav as [$label, $href])
                    @php $active = $current === $href || ($href !== '/' && str_starts_with($current, $href.'/') && $href !== '/services') || ($href === '/services' && str_starts_with($current, '/services') && $current !== '/services/white-label-laravel-development'); @endphp
                    <li>
                        <a href="{{ $href }}" @if ($active) aria-current="page" @endif
                           class="whitespace-nowrap rounded-full px-3 py-2 text-[0.95rem] font-medium no-underline transition {{ $active ? 'bg-white/10 text-white' : 'text-white/75 hover:text-white' }}">{{ $label }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="flex items-center gap-2">
            <a href="{{ Site::bookingUrl() }}" class="btn btn-gold btn-sm hidden whitespace-nowrap sm:inline-flex" data-cta="header-book" @if (Site::bookingIsExternal()) target="_blank" rel="noopener" @endif>Schedule a meeting</a>
            <button type="button" class="grid size-11 place-items-center rounded-full border border-white/20 text-white xl:hidden" data-menu-toggle aria-expanded="false" aria-controls="site-menu">
                <span class="sr-only">Menu</span>
                <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
        </div>
    </div>

    <nav id="site-menu" aria-label="Mobile" class="hidden border-t border-white/10 xl:hidden">
        <ul class="wrap grid gap-1 py-4">
            @foreach (array_merge($nav, [['UAE', '/uae'], ['Australia', '/australia'], ['Contact', '/contact']]) as [$label, $href])
                <li><a href="{{ $href }}" class="block rounded-lg px-3 py-2.5 text-base font-medium text-white/85 no-underline hover:bg-white/5 hover:text-white">{{ $label }}</a></li>
            @endforeach
            <li class="pt-2"><a href="{{ Site::bookingUrl() }}" class="btn btn-gold w-full" data-cta="menu-book">Schedule a meeting</a></li>
        </ul>
    </nav>
</header>
