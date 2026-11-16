@php use App\Support\Site; @endphp
<div class="grid gap-6 lg:grid-cols-3">
    @foreach (config('content.engagements') as $e)
        @php $price = Site::price($e['price_key'], $e['price_suffix']); @endphp
        <article class="card flex flex-col {{ $e['key'] === 'monthly' ? 'border-gold ring-1 ring-gold' : '' }}">
            <h3 class="text-xl">{{ $e['name'] }}</h3>
            <p class="mt-3 text-[1.6rem] font-semibold leading-tight text-ink">
                @if ($price)
                    <span class="block text-sm font-medium text-muted">{{ $e['price_prefix'] }}</span>{{ $price }}
                @else
                    <span class="block text-lg font-medium text-ink">{{ $e['price_fallback'] }}</span>
                @endif
            </p>
            <p class="mt-3 text-muted">{{ $e['best_for'] }}</p>
            <ul class="check-list mt-5 flex-1 space-y-2.5 text-[0.95rem]">
                @foreach ($e['points'] as $point)<li>{{ $point }}</li>@endforeach
            </ul>
        </article>
    @endforeach
</div>
