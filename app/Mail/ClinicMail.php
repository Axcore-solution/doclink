<?php

namespace App\Mail;

use App\Models\Appointment;
use App\Support\Ics;
use Axcore\CoreSaas\Mail\BrandedMailable;
use Axcore\CoreSaas\Models\Organization;

/** All Doclink emails: branded with the clinic, optional PDF/ICS attachments. */
class ClinicMail extends BrandedMailable
{
    public ?string $pdf = null;
    public ?string $pdfName = null;
    public ?string $ics = null;

    public function build(): static
    {
        $m = parent::build();

        if ($this->pdf) {
            $m->attachData($this->pdf, $this->pdfName ?? 'document.pdf', ['mime' => 'application/pdf']);
        }
        if ($this->ics) {
            $m->attachData($this->ics, 'appointment.ics', ['mime' => 'text/calendar; charset=UTF-8; method=PUBLISH']);
        }

        return $m;
    }

    public static function make(Organization $org, string $subject, string $html): self
    {
        return new self($org, $subject, $html);
    }

    private static function detailsTable(Appointment $a): string
    {
        $when = $a->starts_at->format('l, F j, Y').' at '.$a->starts_at->format('g:i A');

        return '<table role="presentation" cellpadding="0" cellspacing="0" style="margin:14px 0;background:#f6f7fb;border-radius:10px;width:100%"><tr><td style="padding:14px 16px;font-size:14px;line-height:1.8;color:#2b3147">'
            .'<b>When:</b> '.e($when).'<br><b>Doctor:</b> '.e($a->doctor->name).($a->doctor->specialty ? ' ('.e($a->doctor->specialty).')' : '').'<br>'
            .'<b>Type:</b> '.($a->type === 'online' ? 'Online consultation' : 'In clinic').'<br>'
            .($a->reason ? '<b>Reason:</b> '.e($a->reason).'<br>' : '')
            .'</td></tr></table>';
    }

    public static function bookedForPatient(Appointment $a): self
    {
        $org = $a->doctor->organization;
        $html = '<p>Hi '.e($a->name).',</p><p>Your appointment at <b>'.e($org->name).'</b> is confirmed.</p>'.self::detailsTable($a)
            .'<p><a href="'.e(route('appointments.public', $a->token)).'" style="display:inline-block;background:'.e($org->brandColor()).';color:#fff;padding:11px 18px;border-radius:9px;text-decoration:none;font-weight:bold">View, reschedule or cancel</a></p>'
            .'<p style="font-size:13px;color:#646a85">The calendar file attached adds it to Google Calendar, Outlook or Apple Calendar. Please bring this email or your phone number to the front desk.</p>';
        $m = new self($org, 'Appointment confirmed: '.$a->starts_at->format('M j, g:i A').' with '.$a->doctor->name, $html);
        $m->ics = Ics::calendar('Appointment', [$a]);

        return $m;
    }

    public static function bookedForDoctor(Appointment $a): self
    {
        $org = $a->doctor->organization;
        $html = '<p>Hello '.e($a->doctor->name).',</p><p>A new appointment was booked.</p>'.self::detailsTable($a)
            .'<p><b>Patient:</b> '.e($a->name).'<br><b>Phone:</b> '.e($a->phone).($a->email ? '<br><b>Email:</b> '.e($a->email) : '').'</p>'
            .'<p><a href="'.e(route('appointments.index', ['date' => $a->starts_at->toDateString()])).'" style="color:'.e($org->brandColor()).';font-weight:bold">Open in Doclink</a></p>';
        $m = new self($org, 'New appointment: '.$a->name.', '.$a->starts_at->format('M j, g:i A'), $html);
        $m->ics = Ics::calendar('Appointment', [$a], true);

        return $m;
    }

    public static function cancelled(Appointment $a, bool $forDoctor): self
    {
        $org = $a->doctor->organization;
        $html = '<p>'.($forDoctor ? 'An appointment was cancelled.' : 'Hi '.e($a->name).', your appointment was cancelled.').'</p>'.self::detailsTable($a);
        $m = new self($org, 'Appointment cancelled: '.$a->starts_at->format('M j, g:i A'), $html);
        $m->ics = Ics::calendar('Appointment', [$a], $forDoctor);

        return $m;
    }

    public static function reminder(Appointment $a): self
    {
        $org = $a->doctor->organization;
        $html = '<p>Hi '.e($a->name).',</p><p>A friendly reminder about your appointment tomorrow at <b>'.e($org->name).'</b>.</p>'.self::detailsTable($a)
            .'<p><a href="'.e(route('appointments.public', $a->token)).'" style="color:'.e($org->brandColor()).';font-weight:bold">Need to cancel? Manage your appointment</a></p>';

        return new self($org, 'Reminder: appointment on '.$a->starts_at->format('M j, g:i A'), $html);
    }
}
