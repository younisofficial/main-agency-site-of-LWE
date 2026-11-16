# CHANGELOG

## v4 (13 Nov 2026): meeting scheduler, privacy policy, Team Cabinets (USA), backlinks kit

| File | What |
|---|---|
| `resources/views/site/book.blade.php`, `BookingController.php`, `app/Support/Booking.php`, `config/booking.php` | **Built-in meeting scheduler `/book-a-call`.** Visitors pick a free slot shown in **their own time zone** (night-time slots hidden); double booking is blocked; works without JavaScript |
| `database/migrations/2026_11_13_000001_create_meetings_table.php`, `app/Models/Meeting.php` | Meetings table (**run `php artisan migrate`**) |
| `app/Mail/MeetingBooked.php`, `MeetingConfirmed.php`, `MeetingCancelled.php` + mail views | Email to you (hello@ + Gmail) and to the visitor, **both with a calendar invite (.ics)**; cancellation email asks the visitor to rebook |
| `app/Support/AdminAlert.php` | **Optional WhatsApp alert** to you through your WaFlow gateway for new bookings and enquiries (`WAFLOW_*` in .env) |
| `resources/views/admin/meetings.blade.php`, `AdminController@meetings` | Admin → **Meetings** tab: upcoming/past, mark done, cancel & ask to rebook |
| `partials/header.blade.php` | Navbar button **"Schedule a meeting"**; every "Book a call" button now opens `/book-a-call` (or Calendly, if you set `BOOKING_URL`) |
| `resources/views/site/privacy.blade.php` | **Privacy policy** page (contact form, booking, cookies, analytics, rights under Australia's Privacy Act and the UAE PDPL), linked from the footer and both forms |
| `config/content.php` | **Team Cabinet Distributors (USA)** project; Verilead now has its real screenshot |
| `public/images/work/teamcabinets.webp`, `verilead.webp` | Your screenshots, cropped (Windows watermark removed) and converted to WebP |
| `home.blade.php`, `work.blade.php` | Proof line: "Live for companies in the USA, Germany & Australia" |
| `public/images/og/*` | Share images for the new pages |
| `tests/Feature/BookingTest.php` | 6 tests: slots, booking + all notifications, no double booking, invite, admin cancel, privacy page |
| `BACKLINKS-KIT-URDU.md` | Every free, legitimate backlink source with ready-to-paste profile text |

**Not added on purpose:** fake/demo testimonials with stock photos (see the reply for why). The testimonials section is ready and appears as soon as a real one is added to `config/testimonials.php`.

## v3 (13 Nov 2026): 7 more real projects + backlink kit

| File | What |
|---|---|
| `config/content.php` → `projects` | 7 new project pages, written only from what is visible on the live sites or already in your old portfolio: **RestroManage** (website, Germany/Australia), **ZAHA Global** (EN/DE corporate site), **NetOPZ**, **Verilead** (own SaaS), **WaFlow Pro** (own Chrome extension), **MentorNet/Ustaad**, **Learning With Earning** |
| `resources/views/site/project.blade.php`, `partials/project-card.blade.php` | Project page template (About → What we built → Stack → live link) with CreativeWork schema |
| `resources/views/site/work.blade.php` | New "More projects" section |
| `resources/views/site/home.blade.php` | "Also built by us" strip linking all 7 projects |
| `resources/views/site/australia.blade.php` | Mentions the RestroManage and ZAHA Global work (both operate in Australia) |
| `resources/views/site/partials/cover.blade.php` | Clean title cover for projects without a screenshot (Verilead, WaFlow Pro) |
| `app/Http/Controllers/SiteController.php`, `SeoController.php` | `/work/{slug}` serves case studies and projects; the sitemap now has 31 URLs |
| `public/images/work/*.webp` (5) | Real screenshots (from your old portfolio), resized to 1200×600 WebP |
| `public/images/og/*.jpg` (+7) | Share images for the new pages |
| `public/llms.txt` | Lists the new projects |
| `deploy/backlink-credit-snippet.html` | "Website by GrowmioTech" footer link to paste on the sites you built (real backlinks) |
| `tests/Feature/InternationalSiteTest.php` | Covers the project pages |

Not added yet (details needed): **utopia.learningwithearning.org**, **APIMStech**, **teamcabinets**.

## v2 (13 Nov 2026): international-only, founder-led, conversion upgrades

### Big changes
- **International clients only.** The Pakistan section (Vue SPA, PKR prices, local services, `/api/*`) is removed. Every old URL (`/pakistan/*`, old service slugs, `/solutions`, `/portfolio`) 301-redirects to the closest international page, so no link ends in a 404.
- **Team = Muhammad Younis only.** Sana removed. Home, About and the Hire page now show one founder-style profile card ("Talk to the developer, not a salesperson") with a "Book a call with Younis" button.
- **OneTechSmart** (not One Tech Mart) everywhere. The case study moved to `/work/onetechsmart`; the old URL 301-redirects.
- **Admin login** is `younisofficial2566@gmail.com` by default (`config/admin.php`). The password is never stored in code; it is set on the server with `php artisan admin:create` (stored hashed).
- **No lead is lost:** enquiries are emailed to both `hello@growmiotech.com` and `younisofficial2566@gmail.com` (`agency.notify_emails`), and the visitor gets a short confirmation email.

### New pages and features
| File | What |
|---|---|
| `resources/views/site/hire.blade.php` + `SiteController@hire` | **New landing page `/hire-laravel-developer`** (high-intent keyword): what you get, 3 ways to hire, comparison table, low-risk start, process, developer profile, FAQ (FAQPage + Service schema) |
| `config/content.php` → new service | **`/services/laravel-maintenance-support`**: upgrades, bug fixes, security, small changes |
| `resources/views/site/partials/compare.blade.php` | Honest comparison table: GrowmioTech vs large outsourcing firm vs freelance marketplace vs local hire (no invented numbers) |
| `resources/views/site/partials/start-small.blade.php` | "Low-risk ways to start": paid task, code review, fixed first release |
| `resources/views/site/blog/posts/how-we-built-a-whatsapp-crm-in-laravel.blade.php` | New article (975 words): WaFlow Hub architecture and lessons |
| `resources/views/site/blog/posts/whatsapp-business-app-vs-api-uae.blade.php` | New article (982 words): app vs API, per-message pricing, AED billing (facts checked against Meta's docs) |
| `app/Mail/EnquiryReceived.php`, `resources/views/mail/enquiry-received.blade.php` | Confirmation email to the person who sent the form |
| `app/Http/Controllers/SeoController.php` | Sitemap + robots (replaces PageController) |
| `public/images/og/*.jpg` (23) | A branded share image for every page (LinkedIn/WhatsApp previews) |
| `public/llms.txt` | Plain summary for AI search tools |
| `app/Support/Seo.php` | Person schema for Younis, per-page share images, `sameAs` from real social links only |

### Changed
| File | Change |
|---|---|
| `config/agency.php` | Rewritten: international only; `notify_emails`; `social` (LinkedIn/Clutch/GitHub via .env) and `founder_linkedin`; all Pakistan keys removed |
| `config/content.php` | Younis-only team with facts; OneTechSmart; maintenance service; hire FAQs; per-model price fallback text |
| `config/blog.php` | 2 new posts |
| `routes/web.php` | Pakistan routes → 301 redirects; `/hire-laravel-developer`; `/work/one-tech-mart` → `/work/onetechsmart` |
| `routes/console.php` | `admin:create` defaults to the configured admin email |
| `app/Http/Controllers/EnquiryController.php` | Emails both addresses + visitor confirmation |
| `resources/views/site/home.blade.php` | Comparison + "start small" section, founder card, full-width "not sure?" card |
| `resources/views/site/partials/header.blade.php` | "Hire a developer" in the nav; desktop nav from 1280 px (no wrapping), menu button below that |
| `resources/views/site/partials/footer.blade.php` | Hire link, social links (when set), "Pakistan clients" link removed |
| `about`, `uae`, `australia`, one blog post, `404` | "Small Laravel studio led by Muhammad Younis" wording |
| `bootstrap/app.php`, `vite.config.js`, `package.json`, `package-lock.json` | API routes and Vue removed from the build |
| `README.md`, `ADMIN-GUIDE.txt` | Rewritten for the new set-up |
| `tests/Feature/InternationalSiteTest.php` | Redirects, Younis-only, OneTechSmart, admin login, both enquiry emails |

### Removed
| File | Why |
|---|---|
| `resources/js/*` (Vue app, 37 files), `resources/css/app.css`, `resources/views/app.blade.php` | Pakistan SPA no longer used |
| `routes/api.php`, `app/Http/Controllers/Api/*`, `StoreContactMessageRequest.php`, `PageController.php` | Only the SPA used them |
| `public/images/examples`, `portfolio`, `samples`, other team photos, `ceo-lwe.webp`, `og-cover.png`, `public/videos` (~4 MB) | Pakistan-section media (including other companies' screenshots) |
| `tests/Feature/ExampleTest.php`, `UPDATE-GUIDE.txt` | Tested/described the removed SPA |

The database tables used by the old section (services, pricing_plans, projects) are **not** dropped. They stay in your database untouched.

---

## v1 (12 Nov 2026): International SEO & conversion update

growmiotech.com is now the international site for the UAE and Australia. The original Pakistan site has moved, unchanged in function, to `/pakistan`.

## Architecture
- International pages are now **server-rendered Blade**, so Google reads the full content without JavaScript. They use their own small CSS (8 KB gzipped) and JS (0.5 KB).
- The original **Vue SPA** still runs, now under `/pakistan/*` (router base `/pakistan/`). Its pricing, estimator, solutions, services, portfolio and `/api/*` all work as before.
- All SEO URLs come from **one value**: `config/agency.php → site_url` (default `https://growmiotech.com`, or `SITE_URL` in .env). A wrong `APP_URL` can no longer leak another domain into canonicals or og tags.

## Added
| File | What it is |
|---|---|
| `app/Http/Controllers/SiteController.php` | All international pages, with title/description/schema per page |
| `app/Http/Controllers/EnquiryController.php` | International contact form: saves to DB (shows in /admin) + emails `agency.email`; honeypot + 3-second time check + rate limit (5/min) |
| `app/Http/Requests/StoreEnquiryRequest.php` | Contact form validation |
| `app/Mail/NewEnquiry.php`, `resources/views/mail/new-enquiry.blade.php` | Enquiry email (Reply-To = the visitor) |
| `app/Support/Site.php` | Helpers: base URL, booking link fallback, WhatsApp link, placeholder detection, prices, GA4/GSC, testimonials |
| `app/Support/Seo.php` | Meta tags + JSON-LD builders (Organization, ProfessionalService, WebSite, Service, BreadcrumbList, FAQPage, BlogPosting) |
| `config/content.php` | All international content: services, case studies, team, FAQs, process, engagement models |
| `config/blog.php` | Blog post list (metadata) |
| `config/testimonials.php` | Empty. The testimonials section stays hidden until real ones are added here |
| `database/migrations/2026_11_12_000001_add_company_country_source_to_contact_messages.php` | Adds nullable `company`, `country`, `source` columns (existing data untouched) |
| `resources/views/site/*.blade.php` | Pages: home, services, service, work, case-study, uae, australia, about, pricing, contact, blog, post |
| `resources/views/site/partials/*.blade.php` | Header (sticky + CTA), footer (all key links + "Pakistan clients"), breadcrumbs, CTA buttons/band, FAQ, cards, case covers, engagements, process, promises, stack, team, testimonials, icons |
| `resources/views/site/blog/posts/*.blade.php` | 3 articles (1,040–1,150 words each) |
| `resources/views/errors/404.blade.php` | Custom 404 (noindex) |
| `resources/css/site.css`, `resources/js/site.js` | New design system (dark #15171C + gold, Poppins + Lora), mobile menu, form helpers, GA4 CTA events |
| `public/fonts/*.woff2` (+ OFL licences) | Self-hosted Poppins (400/500/600/700) and Lora (400, 500 italic), `font-display: swap`, 2 preloaded |
| `public/images/og-cover.jpg` | New 1200×630 social share image |
| `public/images/work/one-tech-mart.webp` | Case study screenshot (1200×600, 46 KB) |
| `public/images/team/muhammad-younis-320.webp` | Team photo (8 KB) |
| `deploy/redirect-old-domain.htaccess`, `deploy/redirect-old-domain.nginx.conf` | 301 rules for agency.learningwithearning.org → growmiotech.com (**not applied**) |
| `deploy/nginx-growmiotech.conf.example` | Example Nginx config with gzip and caching (only for a VPS) |
| `tests/Feature/InternationalSiteTest.php` | 7 tests: pages and canonicals, redirects, sitemap/robots, contact form, spam protection, placeholders, testimonials |
| `SEO-REPORT.md` | Keyword map, all titles/descriptions, schema map, validation results |
| `DEPLOY-GUIDE-URDU.md` | Deployment, post-launch checklist, 8-week blog plan, timelines (Roman Urdu) |

## Changed
| File | Change |
|---|---|
| `routes/web.php` | New international routes; `/pakistan/{any}` for the SPA; 301s: `/portfolio`→`/work`, `/solutions`→`/pakistan/solutions`, `/how-we-work`→`/pricing`, 13 old `/services/{slug}`→`/pakistan/services/{slug}` |
| `config/agency.php` | Added `site_url`, `email` (hello@growmiotech.com), `booking_url`, `prices.*`, `ga4_id`, `gsc_verification` (all placeholders), international phone/hours/location line; `seo` renamed to `pakistan_seo`; Pakistan titles tweaked to avoid duplicates |
| `app/Http/Controllers/PageController.php` | Serves the SPA only under `/pakistan`; canonical/og/schema use `site_url`; sitemap lists all international + Pakistan pages; robots.txt disallows /api and /admin |
| `resources/views/app.blade.php` | Pakistan fallback links point to `/pakistan/...` and link to the international site; geo tags remain only here |
| `resources/js/router.js` | `createWebHistory('/pakistan/')` |
| `resources/js/lib/site.js` | baseUrl = section URL (`/pakistan`) |
| `resources/js/components/SiteFooter.vue` | Link to the international site |
| `resources/js/pages/Portfolio.vue` | Hides screenshots of other companies’ websites (`SHOW_MARKET_EXAMPLES = false`, reversible). Nothing deleted |
| `resources/js/pages/ServiceDetail.vue` | Shorter title/description to stay within limits |
| `resources/css/app.css` | Scans only its own files (smaller CSS) |
| `vite.config.js` | Added `site.css` and `site.js` entries |
| `public/.htaccess` | Added gzip + browser caching (inside `IfModule`, safe on any Apache) |
| `app/Models/ContactMessage.php` | New fillable fields |
| `app/Http/Controllers/AdminController.php`, `resources/views/admin/messages.blade.php` | Admin shows company, country, source and international service names; phone only if given |
| `tests/Feature/ExampleTest.php` | Old tests updated to current data and `/pakistan` URLs (several were already failing before this update) |
| `.env.example` | `APP_URL=https://growmiotech.com` + new optional keys |
| `public/build/*` | Rebuilt production assets |

## Removed from the ZIP
| File | Why |
|---|---|
| `.env`, `.env.live`, `.live.env` | Secrets. Never ship them. Your server keeps its own `.env` |
| `ff` | Contained an `APP_KEY`, committed to GitHub. **Rotate that key if it is in use anywhere** |
| `database/database.sqlite` | Local data file (may contain messages); production uses MySQL |
| `public/robots.txt` | The static file blocked the dynamic `/robots.txt` route (which now points to the right sitemap) |
| `public/images/hero-person.jpg`, `public/images/ceo-lwe.jpg` | Unused, ~1 MB |
| `vendor/`, `node_modules/`, `.git/` | Not shipped, as requested |
