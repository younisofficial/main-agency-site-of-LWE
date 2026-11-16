<?php

/*
 * Everything about GrowmioTech in one place.
 * The website, the SEO tags and Google's structured data all read from here.
 * After editing on the live server run:  php artisan optimize:clear  then  php artisan optimize
 */
return [
    'name' => 'GrowmioTech',
    'domain' => 'growmiotech.com',

    /*
     * The ONE base URL used for canonical links, og:url, og:image, Twitter tags,
     * JSON-LD and the sitemap. It does not depend on APP_URL.
     */
    'site_url' => env('SITE_URL', 'https://growmiotech.com'),

    'tagline' => 'Laravel and custom web app development for businesses and agencies in the UAE and Australia.',
    'location_line' => 'Based in Pakistan, working with clients in the UAE and Australia.',

    // Public contact email shown on the website. REMINDER: create this mailbox.
    'email' => env('AGENCY_EMAIL', 'hello@growmiotech.com'),

    // Contact-form enquiries are emailed to BOTH addresses below, so no lead is lost
    // even before the hello@ mailbox exists. Not shown on the website.
    'notify_emails' => array_filter([
        env('AGENCY_EMAIL', 'hello@growmiotech.com'),
        env('NOTIFY_EMAIL', 'younisofficial2566@gmail.com'),
    ]),

    'phone_international' => '+92 309 7606706',
    'whatsapp' => '923097606706',             // digits only, with country code
    'city' => 'Multan',
    'region' => 'Punjab',
    'country' => 'PK',
    'hours_international' => 'Mon–Sat, 9:00–19:00 Pakistan time (PKT, UTC+5)',

    /*
     * Placeholders. Anything still in [SQUARE_BRACKETS] counts as "not set":
     * the site then falls back to something safe (WhatsApp booking, "quote after a call",
     * no analytics) instead of printing the placeholder.
     */
    'booking_url' => env('BOOKING_URL', '[CALENDLY_LINK]'),   // e.g. https://calendly.com/growmiotech/15min
    'prices' => [
        'fixed_from_usd' => env('PRICE_FIXED_FROM_USD', '[PRICE_FIXED_FROM_USD]'),  // number only, e.g. 1500
        'hourly_usd' => env('PRICE_HOURLY_USD', '[PRICE_HOURLY_USD]'),              // e.g. 25
        'monthly_usd' => env('PRICE_MONTHLY_USD', '[PRICE_MONTHLY_USD]'),           // e.g. 2000
    ],
    'ga4_id' => env('GA4_ID', '[GA4_ID]'),                               // e.g. G-XXXXXXXXXX
    'gsc_verification' => env('GSC_VERIFICATION', '[GSC_VERIFICATION]'), // content="" value from Search Console

    /*
     * Real profile links (full URLs). Shown in the footer and on the About page, and
     * added to Google structured data (sameAs). Leave a value empty to hide it.
     */
    'social' => [
        'linkedin_company' => env('LINKEDIN_COMPANY_URL', ''),   // https://www.linkedin.com/company/growmiotech
        'clutch' => env('CLUTCH_URL', ''),                       // after you create the Clutch profile
        'github' => env('GITHUB_URL', ''),
    ],
    'founder_linkedin' => env('FOUNDER_LINKEDIN_URL', ''),       // Muhammad Younis's LinkedIn profile
];
