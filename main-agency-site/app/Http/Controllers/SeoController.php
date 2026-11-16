<?php

namespace App\Http\Controllers;

use App\Support\Site;

/** sitemap.xml and robots.txt, generated from the same content the pages use. */
class SeoController extends Controller
{
    /** Every indexable page. Add new static pages here. */
    public const STATIC_PAGES = [
        '/' => '1.0',
        '/services' => '0.8',
        '/hire-laravel-developer' => '0.9',
        '/work' => '0.8',
        '/uae' => '0.8',
        '/australia' => '0.8',
        '/pricing' => '0.8',
        '/about' => '0.7',
        '/contact' => '0.7',
        '/book-a-call' => '0.7',
        '/privacy-policy' => '0.3',
        '/blog' => '0.7',
    ];

    public function sitemap()
    {
        $urls = collect();
        $add = fn (string $path, string $priority, ?string $lastmod = null) => $urls->push([
            'loc' => Site::url($path), 'priority' => $priority, 'lastmod' => $lastmod,
        ]);

        foreach (self::STATIC_PAGES as $path => $priority) {
            $add($path, $priority);
        }
        foreach (config('content.services') as $service) {
            $add('/services/'.$service['slug'], '0.9');
        }
        foreach (config('content.work') as $case) {
            $add('/work/'.$case['slug'], '0.7');
        }
        foreach (config('content.projects') as $project) {
            $add('/work/'.$project['slug'], '0.6');
        }
        foreach (config('blog') as $post) {
            $add('/blog/'.$post['slug'], '0.6', $post['updated'] ?? $post['date']);
        }

        return response()->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots()
    {
        $sitemap = Site::url('/sitemap.xml');

        return response("User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /contact?sent\n\nSitemap: {$sitemap}\n")
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
