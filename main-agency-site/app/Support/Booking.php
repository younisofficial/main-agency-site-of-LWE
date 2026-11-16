<?php

namespace App\Support;

use App\Models\Meeting;
use Illuminate\Support\Carbon;

/** Works out which call slots are free. All slots are returned in UTC. */
class Booking
{
    /** @return array<int, Carbon> */
    public static function availableSlots(): array
    {
        $c = config('booking');
        $tz = $c['timezone'];
        $earliest = now()->addHours($c['min_notice_hours']);
        $taken = Meeting::where('status', 'booked')->where('starts_at', '>=', now()->subDay())
            ->get(['starts_at', 'ends_at']);

        $slots = [];
        $day = now($tz)->startOfDay();
        for ($i = 0; $i <= $c['days_ahead']; $i++, $day = $day->copy()->addDay()) {
            if (! in_array($day->dayOfWeekIso, $c['days'], true) || in_array($day->toDateString(), $c['blocked'], true)) {
                continue;
            }
            $start = Carbon::parse($day->toDateString().' '.$c['start'], $tz);
            $end = Carbon::parse($day->toDateString().' '.$c['end'], $tz);
            for ($t = $start->copy(); $t->copy()->addMinutes($c['duration'])->lte($end); $t->addMinutes($c['step'])) {
                $utc = $t->copy()->utc();
                $utcEnd = $utc->copy()->addMinutes($c['duration']);
                if ($utc->lt($earliest)) {
                    continue;
                }
                $clash = $taken->contains(fn ($m) => $m->starts_at->lt($utcEnd) && $m->ends_at->gt($utc));
                if (! $clash) {
                    $slots[] = $utc;
                }
            }
        }

        return $slots;
    }

    public static function isAvailable(Carbon $slot): bool
    {
        foreach (self::availableSlots() as $s) {
            if ($s->equalTo($slot)) {
                return true;
            }
        }

        return false;
    }

    public static function meetingLink(): ?string
    {
        $link = config('booking.meeting_link');

        return Site::isSet($link) ? $link : null;
    }

    /** A calendar invite (.ics) both sides can add to Google Calendar / Outlook / Apple Calendar. */
    public static function ics(Meeting $m, string $title): string
    {
        $fmt = fn (Carbon $d) => $d->copy()->utc()->format('Ymd\THis\Z');
        $link = self::meetingLink();
        $desc = 'Free 15-minute call with GrowmioTech (Muhammad Younis).'.($link ? '\nJoin: '.$link : '\nThe video call link will be emailed before the call.');
        $esc = fn ($s) => str_replace([',', ';'], ['\,', '\;'], $s);

        return implode("\r\n", [
            'BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//GrowmioTech//Booking//EN', 'CALSCALE:GREGORIAN', 'METHOD:PUBLISH',
            'BEGIN:VEVENT',
            'UID:'.$m->token.'@growmiotech.com',
            'DTSTAMP:'.$fmt(now()),
            'DTSTART:'.$fmt($m->starts_at),
            'DTEND:'.$fmt($m->ends_at),
            'SUMMARY:'.$esc($title),
            'DESCRIPTION:'.$esc($desc),
            'LOCATION:'.$esc($link ?: 'Video call (link by email)'),
            'ORGANIZER;CN=GrowmioTech:mailto:'.Site::email(),
            'END:VEVENT', 'END:VCALENDAR', '',
        ]);
    }
}
