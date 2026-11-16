@php use App\Support\Site; $where = $where ?? 'section'; @endphp
<div class="flex flex-wrap items-center gap-3 {{ $class ?? '' }}">
    <a href="{{ Site::bookingUrl() }}" class="btn btn-gold" data-cta="{{ $where }}-book" @if (Site::bookingIsExternal()) target="_blank" rel="noopener" @endif>
        @include('site.partials.icon', ['name' => 'calendar', 'class' => 'size-5']) {{ $label ?? 'Book a free 15-min call' }}
    </a>
    <a href="{{ Site::whatsappUrl($whatsappText ?? 'Hi GrowmioTech, I found you on growmiotech.com and would like to discuss a project.') }}" class="btn btn-line" data-cta="{{ $where }}-whatsapp" target="_blank" rel="noopener">
        @include('site.partials.icon', ['name' => 'whatsapp', 'class' => 'size-5 text-whatsapp']) WhatsApp
    </a>
    <a href="mailto:{{ Site::email() }}" class="link-arrow ml-1" data-cta="{{ $where }}-email">or email {{ Site::email() }}</a>
</div>
