<?php

namespace App\Support;

use App\Models\Appointment;
use Illuminate\Support\Carbon;

/** Calendar files and links, so appointments land in Google Calendar, Outlook or Apple Calendar. */
final class Ics
{
    private static function esc(string $s): string
    {
        return str_replace(["\\", ";", ",", "\r\n", "\n"], ["\\\\", "\\;", "\\,", "\\n", "\\n"], $s);
    }

    private static function stamp(Carbon $d): string
    {
        return $d->copy()->utc()->format('Ymd\THis\Z');
    }

    /** Folds lines to 75 octets as the iCalendar spec requires. */
    private static function fold(string $line): string
    {
        $out = '';
        while (strlen($line) > 74) {
            $out .= mb_strcut($line, 0, 74)."\r\n ";
            $line = mb_strcut($line, 74);
        }

        return $out.$line;
    }

    public static function describe(Appointment $a): array
    {
        $a->loadMissing('doctor.organization');
        $org = $a->doctor->organization;
        $summary = __($a->type === 'online' ? 'mail.ics.summary_online' : 'mail.ics.summary_clinic', ['doctor' => $a->doctor->name]);
        $place = $a->type === 'online' ? __('mail.ics.place_online') : trim($org->name.($org->address ? ', '.$org->address : ''));
        $desc = $org->name."\n".__('common.patient').': '.$a->name.($a->reason ? "\n".__('mail.reason').': '.$a->reason : '')."\n".__('mail.ics.manage').': '.route('appointments.public', $a->token);

        return [$summary, $place, $desc];
    }

    public static function event(Appointment $a, bool $forDoctor = false): string
    {
        [$summary, $place, $desc] = self::describe($a);
        if ($forDoctor) {
            $summary = ($a->type === 'online' ? __('mail.ics.online_prefix').' ' : '').$a->name.($a->doctor->specialty ? ' ('.$a->doctor->specialty.')' : '');
        }

        $lines = [
            'BEGIN:VEVENT',
            'UID:appt-'.$a->id.'-'.substr($a->token, 0, 8).'@doclink.axcore.org',
            'DTSTAMP:'.self::stamp(now()),
            'DTSTART:'.self::stamp($a->starts_at),
            'DTEND:'.self::stamp($a->ends_at),
            'SUMMARY:'.self::esc($summary),
            'LOCATION:'.self::esc($place),
            'DESCRIPTION:'.self::esc($desc),
            'STATUS:'.($a->status === 'cancelled' ? 'CANCELLED' : 'CONFIRMED'),
            'BEGIN:VALARM', 'ACTION:DISPLAY', 'DESCRIPTION:'.self::esc(__('mail.ics.alarm')), 'TRIGGER:-PT60M', 'END:VALARM',
            'END:VEVENT',
        ];

        return implode("\r\n", array_map([self::class, 'fold'], $lines))."\r\n";
    }

    public static function calendar(string $name, iterable $appointments, bool $forDoctor = false): string
    {
        $body = '';
        foreach ($appointments as $a) {
            $body .= self::event($a, $forDoctor);
        }

        return "BEGIN:VCALENDAR\r\nVERSION:2.0\r\nPRODID:-//Axcore Solutions//Doclink//EN\r\nCALSCALE:GREGORIAN\r\nMETHOD:PUBLISH\r\nX-WR-CALNAME:".self::esc($name)."\r\n".$body."END:VCALENDAR\r\n";
    }

    public static function googleLink(Appointment $a): string
    {
        [$summary, $place, $desc] = self::describe($a);

        return 'https://calendar.google.com/calendar/render?'.http_build_query([
            'action' => 'TEMPLATE', 'text' => $summary,
            'dates' => $a->starts_at->copy()->utc()->format('Ymd\THis\Z').'/'.$a->ends_at->copy()->utc()->format('Ymd\THis\Z'),
            'details' => $desc, 'location' => $place,
        ]);
    }

    public static function outlookLink(Appointment $a): string
    {
        [$summary, $place, $desc] = self::describe($a);

        return 'https://outlook.live.com/calendar/0/deeplink/compose?'.http_build_query([
            'path' => '/calendar/action/compose', 'rru' => 'addevent', 'subject' => $summary,
            'startdt' => $a->starts_at->copy()->utc()->format('Y-m-d\TH:i:s\Z'), 'enddt' => $a->ends_at->copy()->utc()->format('Y-m-d\TH:i:s\Z'),
            'body' => $desc, 'location' => $place,
        ]);
    }
}
