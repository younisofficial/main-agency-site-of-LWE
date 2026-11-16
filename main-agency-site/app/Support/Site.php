<?php

namespace App\Support;

/**
 * Small helpers the international (Blade) pages use for links, placeholders and SEO.
 * Everything reads from config/agency.php so there is one place to change things.
 */
class Site
{
    /** A config value counts as "set" when it is not empty and not a [PLACEHOLDER]. */
    public static function isSet(?string $value): bool
    {
        $value = trim((string) $value);

        return $value !== '' && ! str_starts_with($value, '[');
    }

    /** Absolute URL on the live domain, e.g. url('/work') → https://growmiotech.com/work */
    public static function url(string $path = '/'): string
    {
        $base = rtrim(config('agency.site_url'), '/');
        $path = '/'.ltrim($path, '/');

        return $path === '/' ? $base.'/' : $base.$path;
    }

    public static function email(): string
    {
        return (string) config('agency.email');
    }

    /** Calendly (or similar) link if set, otherwise the call-booking box on the contact page. */
    public static function bookingUrl(): string
    {
        $url = config('agency.booking_url');

        return self::isSet($url) ? $url : '/book-a-call';
    }

    public static function bookingIsExternal(): bool
    {
        return self::isSet(config('agency.booking_url'));
    }

    public static function whatsappUrl(string $text = 'Hi GrowmioTech, I found you on growmiotech.com and would like to discuss a project.'): string
    {
        return 'https://wa.me/'.config('agency.whatsapp').'?text='.rawurlencode($text);
    }

    public static function phoneHref(): string
    {
        return 'tel:+'.config('agency.whatsapp');
    }

    /** "From $1,500" when the price is set in config, otherwise null. */
    public static function price(string $key, string $suffix = ''): ?string
    {
        $value = config("agency.prices.$key");
        if (! self::isSet($value) || ! is_numeric(str_replace(',', '', $value))) {
            return null;
        }

        return '$'.number_format((float) str_replace(',', '', $value)).$suffix;
    }

    public static function ga4Id(): ?string
    {
        $id = config('agency.ga4_id');

        return self::isSet($id) ? $id : null;
    }

    public static function gscVerification(): ?string
    {
        $code = config('agency.gsc_verification');

        return self::isSet($code) ? $code : null;
    }

    /** Real testimonials only. The section stays hidden while this list is empty. */
    public static function testimonials(): array
    {
        return array_values(array_filter(config('testimonials', []), fn ($t) => ! empty($t['quote']) && ! empty($t['name'])));
    }
}
