<ul class="flex flex-wrap gap-2.5" aria-label="Technology we use">
    @foreach ($items ?? config('content.stack') as $tech)<li class="chip">{{ $tech }}</li>@endforeach
</ul>
