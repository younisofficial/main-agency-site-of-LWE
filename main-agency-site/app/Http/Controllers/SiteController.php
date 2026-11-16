<?php

namespace App\Http\Controllers;

use App\Support\Seo;
use Illuminate\Support\Arr;

/**
 * International pages (growmiotech.com). Server-rendered Blade, so Google reads
 * the full content without running JavaScript. Content: config/content.php and config/blog.php.
 */
class SiteController extends Controller
{
    public function home()
    {
        return view('site.home', [
            'seo' => Seo::make([
                'title' => 'Laravel & Custom Web App Developers | GrowmioTech',
                'description' => 'Laravel and custom web app developers for businesses and agencies in the UAE and Australia. CRMs, SaaS, WhatsApp automation and white-label work.',
                'path' => '/',
                'schemas' => [
                    Seo::organization(true),
                    Seo::business(),
                    Seo::website(),
                    Seo::faq(config('content.home_faqs')),
                ],
            ]),
            'services' => config('content.services'),
            'work' => config('content.work'),
            'posts' => array_slice(config('blog'), 0, 3),
        ]);
    }

    public function services()
    {
        return view('site.services', [
            'seo' => Seo::make([
                'title' => 'Web App, Laravel, CRM & AI Services | GrowmioTech',
                'description' => 'Custom web apps, Laravel development, white-label work for agencies, CRM and WhatsApp automation, and AI features for teams in the UAE and Australia.',
                'path' => '/services',
                'breadcrumbs' => [['Services', '/services']],
                'schemas' => [[
                    '@type' => 'ItemList',
                    'itemListElement' => collect(config('content.services'))->values()->map(fn ($s, $i) => [
                        '@type' => 'ListItem', 'position' => $i + 1, 'name' => $s['name'], 'url' => \App\Support\Site::url('/services/'.$s['slug']),
                    ])->all(),
                ]],
            ]),
            'services' => config('content.services'),
        ]);
    }

    public function service(string $slug)
    {
        $service = $this->find('content.services', $slug);
        $path = '/services/'.$slug;

        return view('site.service', [
            'seo' => Seo::make([
                'title' => $service['title'],
                'description' => $service['description'],
                'path' => $path,
                'breadcrumbs' => [['Services', '/services'], [$service['name'], $path]],
                'schemas' => [
                    Seo::service($service['name'], $service['description'], $path),
                    Seo::faq($service['faqs']),
                ],
            ]),
            'service' => $service,
            'work' => $this->pick('content.work', $service['work']),
            'posts' => $this->pick('blog', $service['posts']),
            'others' => collect(config('content.services'))->where('slug', '!=', $slug)->values()->all(),
        ]);
    }

    public function hire()
    {
        $description = 'Hire a remote Laravel developer by the hour, project or month. Weekly demos, NDA on request, you own the code. For UAE and Australian teams.';

        return view('site.hire', [
            'seo' => Seo::make([
                'title' => 'Hire a Remote Laravel Developer | GrowmioTech',
                'description' => $description,
                'path' => '/hire-laravel-developer',
                'breadcrumbs' => [['Hire a Laravel developer', '/hire-laravel-developer']],
                'schemas' => [
                    Seo::service('Remote Laravel developer for hire', $description, '/hire-laravel-developer'),
                    Seo::faq(config('content.hire_faqs')),
                ],
            ]),
        ]);
    }

    public function work()
    {
        return view('site.work', [
            'seo' => Seo::make([
                'title' => 'Our Work: Laravel & Web App Case Studies | GrowmioTech',
                'description' => 'Real projects: a WhatsApp CRM running 15+ numbers, a Laravel store, an LMS, our own SaaS and websites for companies in the USA, Germany and Australia.',
                'path' => '/work',
                'breadcrumbs' => [['Work', '/work']],
            ]),
            'work' => config('content.work'),
            'projects' => config('content.projects'),
        ]);
    }

    public function caseStudy(string $slug)
    {
        if (! collect(config('content.work'))->firstWhere('slug', $slug)) {
            return $this->project($slug);
        }

        $case = $this->find('content.work', $slug);
        $path = '/work/'.$slug;

        return view('site.case-study', [
            'seo' => Seo::make([
                'title' => $case['title'],
                'description' => $case['description'],
                'path' => $path,
                'image_alt' => $case['name'].' case study',
                'breadcrumbs' => [['Work', '/work'], [$case['name'], $path]],
            ]),
            'case' => $case,
            'services' => $this->pick('content.services', $case['services']),
            'posts' => $this->pick('blog', $case['posts']),
            'others' => collect(config('content.work'))->where('slug', '!=', $slug)->values()->all(),
        ]);
    }

    private function project(string $slug)
    {
        $project = $this->find('content.projects', $slug);
        $path = '/work/'.$slug;

        return view('site.project', [
            'seo' => Seo::make([
                'title' => $project['title'],
                'description' => $project['description'],
                'path' => $path,
                'image_alt' => $project['name'].' project',
                'breadcrumbs' => [['Work', '/work'], [$project['name'], $path]],
                'schemas' => [array_filter([
                    '@type' => 'CreativeWork',
                    'name' => $project['name'],
                    'description' => $project['description'],
                    'url' => \App\Support\Site::url($path),
                    'sameAs' => $project['url'] ?? null,
                    'creator' => ['@id' => \App\Support\Site::url('/').'#organization'],
                ])],
            ]),
            'project' => $project,
            'services' => $this->pick('content.services', $project['services']),
            'cases' => config('content.work'),
            'others' => collect(config('content.projects'))->where('slug', '!=', $slug)->take(3)->values()->all(),
        ]);
    }

    public function uae()
    {
        $description = 'Custom web apps, Laravel development and WhatsApp CRMs for UAE businesses. Pakistan is one hour ahead of Dubai, so our working days overlap.';

        return view('site.uae', [
            'seo' => Seo::make([
                'title' => 'Custom Web App & CRM Development for UAE Businesses',
                'description' => $description,
                'path' => '/uae',
                'breadcrumbs' => [['UAE', '/uae']],
                'schemas' => [
                    Seo::service('Custom web app and CRM development for UAE businesses', $description, '/uae', [['@type' => 'Country', 'name' => 'United Arab Emirates']]),
                    Seo::faq(config('content.uae_faqs')),
                ],
            ]),
            'work' => config('content.work'),
        ]);
    }

    public function australia()
    {
        $description = 'Offshore Laravel developers for Australian businesses and agencies. White-label, NDA on request, you own the code, and our day overlaps your afternoon.';

        return view('site.australia', [
            'seo' => Seo::make([
                'title' => 'Offshore Laravel Developers for Australia | GrowmioTech',
                'description' => $description,
                'path' => '/australia',
                'breadcrumbs' => [['Australia', '/australia']],
                'schemas' => [
                    Seo::service('Offshore Laravel development for Australian businesses and agencies', $description, '/australia', [['@type' => 'Country', 'name' => 'Australia']]),
                    Seo::faq(config('content.australia_faqs')),
                ],
            ]),
            'work' => config('content.work'),
        ]);
    }

    public function about()
    {
        return view('site.about', [
            'seo' => Seo::make([
                'title' => 'About GrowmioTech: A Small Laravel Team in Pakistan',
                'description' => 'GrowmioTech is a small web development team in Multan, Pakistan, led by Laravel developer Muhammad Younis. Who we are, how we work and what we value.',
                'path' => '/about',
                'breadcrumbs' => [['About', '/about']],
                'schemas' => [[
                    '@type' => 'AboutPage',
                    'url' => \App\Support\Site::url('/about'),
                    'about' => ['@id' => \App\Support\Site::url('/').'#organization'],
                ], Seo::person()],
            ]),
            'team' => config('content.team'),
        ]);
    }

    public function pricing()
    {
        return view('site.pricing', [
            'seo' => Seo::make([
                'title' => 'Pricing & How We Work: Fixed, Hourly or Monthly',
                'description' => 'Three ways to work with GrowmioTech: fixed-price projects, hourly work or a dedicated Laravel developer each month. How our process works, step by step.',
                'path' => '/pricing',
                'breadcrumbs' => [['Pricing & how we work', '/pricing']],
                'schemas' => [Seo::faq(config('content.pricing_faqs'))],
            ]),
        ]);
    }

    public function contact()
    {
        return view('site.contact', [
            'seo' => Seo::make([
                'title' => 'Contact GrowmioTech: Book a Free 15-minute Call',
                'description' => 'Tell us about your project. Book a free 15-minute call, send a short form, email us or message us on WhatsApp. A developer reads every enquiry.',
                'path' => '/contact',
                'breadcrumbs' => [['Contact', '/contact']],
                'schemas' => [[
                    '@type' => 'ContactPage',
                    'url' => \App\Support\Site::url('/contact'),
                    'about' => ['@id' => \App\Support\Site::url('/').'#organization'],
                ]],
            ]),
            'services' => config('content.services'),
        ]);
    }

    public function privacy()
    {
        return view('site.privacy', [
            'seo' => Seo::make([
                'title' => 'Privacy Policy | GrowmioTech',
                'description' => 'How GrowmioTech collects, uses and protects personal information sent through growmiotech.com, and how to access, correct or delete it.',
                'path' => '/privacy-policy',
                'breadcrumbs' => [['Privacy policy', '/privacy-policy']],
            ]),
        ]);
    }

    public function blog()
    {
        return view('site.blog', [
            'seo' => Seo::make([
                'title' => 'Blog: Laravel, Custom CRMs & Offshore Development',
                'description' => 'Practical articles on white-label Laravel development, custom CRMs and hiring offshore developers, written by the GrowmioTech team.',
                'path' => '/blog',
                'breadcrumbs' => [['Blog', '/blog']],
            ]),
            'posts' => config('blog'),
        ]);
    }

    public function post(string $slug)
    {
        $post = $this->find('blog', $slug);
        $path = '/blog/'.$slug;

        return view('site.post', [
            'seo' => Seo::make([
                'title' => $post['title'],
                'description' => $post['description'],
                'path' => $path,
                'type' => 'article',
                'published' => $post['date'],
                'breadcrumbs' => [['Blog', '/blog'], [$post['h1'], $path]],
                'schemas' => [Seo::article($post)],
            ]),
            'post' => $post,
            'services' => $this->pick('content.services', $post['services']),
            'others' => collect(config('blog'))->where('slug', '!=', $slug)->values()->all(),
        ]);
    }

    private function find(string $key, string $slug): array
    {
        $item = collect(config($key))->firstWhere('slug', $slug);
        abort_unless($item, 404);

        return $item;
    }

    private function pick(string $key, array $slugs): array
    {
        $all = collect(config($key))->keyBy('slug');

        return collect($slugs)->map(fn ($s) => $all->get($s))->filter()->values()->all();
    }
}
