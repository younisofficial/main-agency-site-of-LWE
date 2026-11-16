# GrowmioTech website (growmiotech.com)

International agency site for UAE and Australian clients. Laravel 12 + Blade (server-rendered), Tailwind CSS v4 via Vite.

## Content kahan badalna hai
| Kya | File |
|---|---|
| Email, WhatsApp, booking link, prices, GA4, Search Console, social links | `config/agency.php` (ya `.env`) |
| Services, case studies, Younis ka profile, FAQs, process | `config/content.php` |
| Blog posts ki list | `config/blog.php` + text `resources/views/site/blog/posts/{slug}.blade.php` |
| Asal testimonials (khali = section hidden) | `config/testimonials.php` |
| Pages ka design/layout | `resources/views/site/` |

Live server par config badalne ke baad: `php artisan optimize:clear` phir `php artisan optimize`.

## Local par chalana (🖥️ Windows PC, project folder mein terminal)
```
composer install
npm install
copy .env.example .env
php artisan key:generate
php artisan migrate
npm run build
php artisan serve
```
Phir browser mein http://127.0.0.1:8000 kholen. Tests: `php artisan test`.

Deployment aur launch ke steps: `DEPLOY-GUIDE-URDU.md`. Kya badla: `CHANGELOG.md`. SEO details: `SEO-REPORT.md`.
