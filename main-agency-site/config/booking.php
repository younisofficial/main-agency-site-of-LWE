<?php

/*
 * Built-in meeting scheduler (/book-a-call). Visitors pick a free slot in THEIR time zone;
 * you get an email (and optionally a WhatsApp message) and the meeting appears in /admin/meetings.
 * After editing on the live server run: php artisan optimize:clear && php artisan optimize
 */
return [
    'timezone' => 'Asia/Karachi',          // your working time zone
    'days' => [1, 2, 3, 4, 5, 6],          // 1 = Monday … 7 = Sunday
    'start' => '09:00',                    // first slot (your time)
    'end' => '19:00',                      // last meeting must end by this time
    'duration' => 15,                      // minutes per meeting
    'step' => 30,                          // a new slot every N minutes
    'min_notice_hours' => 12,              // earliest bookable slot from now
    'days_ahead' => 14,                    // how far ahead people can book
    'blocked' => [                         // optional: dates you are off, e.g. '2026-12-25'
    ],

    // Your fixed video-call link (Google Meet personal room, Zoom, Teams). Leave as placeholder
    // and the confirmation says you will email the link before the call.
    'meeting_link' => env('MEETING_LINK', '[MEETING_LINK]'),

    /*
     * Optional WhatsApp alert through your own WaFlow gateway. Leave empty to switch off.
     * Sends: POST {url}/sessions/{session}/send  with header X-Gateway-Token and JSON {to, text}
     */
    'whatsapp_alert' => [
        'url' => env('WAFLOW_GATEWAY_URL', ''),        // e.g. https://gw.learningwithearning.org
        'session' => env('WAFLOW_SESSION_ID', ''),
        'token' => env('WAFLOW_GATEWAY_TOKEN', ''),
        'to' => env('ADMIN_WHATSAPP', '923097606706'),
    ],
];
