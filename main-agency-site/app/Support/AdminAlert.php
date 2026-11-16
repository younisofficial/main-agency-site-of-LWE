<?php

namespace App\Support;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/** Optional WhatsApp alert to you through your own WaFlow gateway (config/booking.php). */
class AdminAlert
{
    public static function whatsapp(string $text): void
    {
        $c = config('booking.whatsapp_alert');
        if (empty($c['url']) || empty($c['session']) || empty($c['token']) || empty($c['to'])) {
            return; // not configured: email notifications still go out
        }

        try {
            Http::timeout(6)->withHeaders(['X-Gateway-Token' => $c['token']])
                ->post(rtrim($c['url'], '/').'/sessions/'.$c['session'].'/send', ['to' => $c['to'], 'text' => $text]);
        } catch (\Throwable $e) {
            Log::warning('WhatsApp alert failed: '.$e->getMessage());
        }
    }
}
