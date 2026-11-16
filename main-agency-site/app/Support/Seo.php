<?php

namespace App\Support;

/**
 * Builds the <head> SEO data and JSON-LD for the international pages.
 * Every URL comes from Site::url(), which reads config('agency.site_url').
 */
class Seo
{
    /**
     * @param  array  $page  title, description, path, [breadcrumbs => [[name, path], ...]], [schemas => [...]],
     *                       [image], [type => website|article], [noindex => bool]
     */
    public static function make(array $page): array
    {
        $path = $page['path'] ?? '/';
        $canonical = Site::url($path);
        $crumbs = $page['breadcrumbs'] ?? [];

        $graph = [self::organization()];
        if ($crumbs) {
            $graph[] = self::breadcrumbs($crumbs);
        }
        foreach ($page['schemas'] ?? [] as $schema) {
            $graph[] = $schema;
        }

        return [
            'title' => $page['title'],
            'description' => $page['description'],
            'canonical' => $canonical,
            'noindex' => $page['noindex'] ?? false,
            'type' => $page['type'] ?? 'website',
            'image' => Site::url($page['image'] ?? self::shareImage($path)),
            'image_alt' => $page['image_alt'] ?? config('agency.name').': Laravel and custom web app development for the UAE and Australia',
            'breadcrumbs' => $crumbs,
            'published' => $page['published'] ?? null,
            'jsonld' => ($page['noindex'] ?? false) ? null : ['@context' => 'https://schema.org', '@graph' => $graph],
        ];
    }

    /** Per-page social share image (public/images/og/{path}.jpg) if it exists, else the default cover. */
    public static function shareImage(string $path): string
    {
        $name = trim(str_replace('/', '-', $path), '-');
        $file = '/images/og/'.($name === '' ? 'home' : $name).'.jpg';

        return is_file(public_path($file)) ? $file : '/images/og-cover.jpg';
    }

    public static function organization(bool $full = false): array
    {
        $org = [
            '@type' => 'Organization',
            '@id' => Site::url('/').'#organization',
            'name' => config('agency.name'),
            'url' => Site::url('/'),
            'logo' => Site::url('/images/logo.png'),
            'email' => Site::email(),
            'telephone' => '+'.config('agency.whatsapp'),
        ];

        $social = array_values(array_filter(config('agency.social', [])));
        if ($social) {
            $org['sameAs'] = $social;
        }

        if ($full) {
            $org['description'] = config('agency.tagline').' '.config('agency.location_line');
            $org['address'] = self::address();
            $org['employee'] = collect(config('content.team'))->map(fn ($p) => [
                '@type' => 'Person',
                'name' => $p['name'],
                'jobTitle' => $p['role'],
            ])->all();
            $org['contactPoint'] = [[
                '@type' => 'ContactPoint',
                'contactType' => 'sales',
                'email' => Site::email(),
                'telephone' => '+'.config('agency.whatsapp'),
                'availableLanguage' => ['English', 'Urdu'],
            ]];
        }

        return $org;
    }

    /** ProfessionalService node for the home page. Address is the real one: Multan, Pakistan. */
    public static function business(): array
    {
        return [
            '@type' => 'ProfessionalService',
            '@id' => Site::url('/').'#business',
            'name' => config('agency.name'),
            'url' => Site::url('/'),
            'image' => Site::url('/images/og-cover.jpg'),
            'logo' => Site::url('/images/logo.png'),
            'description' => config('agency.tagline').' '.config('agency.location_line'),
            'email' => Site::email(),
            'telephone' => '+'.config('agency.whatsapp'),
            'address' => self::address(),
            'areaServed' => [
                ['@type' => 'Country', 'name' => 'United Arab Emirates'],
                ['@type' => 'Country', 'name' => 'Australia'],
            ],
            'knowsAbout' => config('content.stack'),
            'parentOrganization' => ['@id' => Site::url('/').'#organization'],
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => 'Services',
                'itemListElement' => collect(config('content.services'))->map(fn ($s) => [
                    '@type' => 'Offer',
                    'itemOffered' => ['@type' => 'Service', 'name' => $s['name'], 'url' => Site::url('/services/'.$s['slug'])],
                ])->all(),
            ],
        ];
    }

    /** The lead developer, shown on the About page. */
    public static function person(): array
    {
        $p = config('content.team')[0];

        return array_filter([
            '@type' => 'Person',
            '@id' => Site::url('/about').'#younis',
            'name' => $p['name'],
            'jobTitle' => $p['role'],
            'image' => Site::url($p['photo']),
            'worksFor' => ['@id' => Site::url('/').'#organization'],
            'knowsAbout' => config('content.stack'),
            'sameAs' => array_values(array_filter([config('agency.founder_linkedin')])) ?: null,
        ]);
    }

    public static function website(): array
    {
        return [
            '@type' => 'WebSite',
            '@id' => Site::url('/').'#website',
            'name' => config('agency.name'),
            'url' => Site::url('/'),
            'inLanguage' => 'en',
            'publisher' => ['@id' => Site::url('/').'#organization'],
        ];
    }

    public static function address(): array
    {
        return [
            '@type' => 'PostalAddress',
            'addressLocality' => config('agency.city'),
            'addressRegion' => config('agency.region'),
            'addressCountry' => config('agency.country'),
        ];
    }

    /** @param array $crumbs [[name, path], ...] — Home is added automatically. */
    public static function breadcrumbs(array $crumbs): array
    {
        $items = array_merge([['Home', '/']], $crumbs);

        return [
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($items)->values()->map(fn ($c, $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $c[0],
                'item' => Site::url($c[1]),
            ])->all(),
        ];
    }

    /** @param array $faqs [[question, answer], ...] — must match the FAQ shown on the page. */
    public static function faq(array $faqs): array
    {
        return [
            '@type' => 'FAQPage',
            'mainEntity' => collect($faqs)->map(fn ($f) => [
                '@type' => 'Question',
                'name' => $f[0],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]],
            ])->all(),
        ];
    }

    public static function service(string $name, string $description, string $path, ?array $areas = null): array
    {
        return array_filter([
            '@type' => 'Service',
            'name' => $name,
            'serviceType' => $name,
            'description' => $description,
            'url' => Site::url($path),
            'provider' => ['@id' => Site::url('/').'#organization'],
            'areaServed' => $areas ?? [
                ['@type' => 'Country', 'name' => 'United Arab Emirates'],
                ['@type' => 'Country', 'name' => 'Australia'],
            ],
        ]);
    }

    public static function article(array $post): array
    {
        return [
            '@type' => 'BlogPosting',
            'headline' => $post['h1'],
            'description' => $post['description'],
            'url' => Site::url('/blog/'.$post['slug']),
            'mainEntityOfPage' => Site::url('/blog/'.$post['slug']),
            'datePublished' => $post['date'],
            'dateModified' => $post['updated'] ?? $post['date'],
            'image' => Site::url($post['image'] ?? self::shareImage('/blog/'.$post['slug'])),
            'inLanguage' => 'en',
            'author' => ['@type' => 'Person', '@id' => Site::url('/about').'#younis', 'name' => $post['author'] ?? 'Muhammad Younis', 'url' => Site::url('/about')],
            'publisher' => ['@id' => Site::url('/').'#organization'],
            'keywords' => $post['keyword'],
        ];
    }
}
