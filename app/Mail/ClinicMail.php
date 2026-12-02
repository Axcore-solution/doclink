<?php

namespace App\Mail;

use App\Models\Appointment;
use App\Support\Fmt;
use App\Support\Ics;
use Axcore\CoreSaas\Mail\BrandedMailable;
use Axcore\CoreSaas\Models\Organization;
use Axcore\CoreSaas\Support\Locales;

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

    /** Language for a mail: the patient's booking language, or the clinic's for staff. */
    private static function loc(Appointment $a, bool $staff): string
    {
        $org = $a->doctor->organization;

        return $staff ? Fmt::orgLocale($org) : (Locales::valid($a->locale) ? $a->locale : Fmt::orgLocale($org));
    }

    private static function detailsTable(Appointment $a): string
    {
        $when = __('mail.when_value', ['date' => Fmt::longDate($a->starts_at), 'time' => Fmt::time($a->starts_at)]);

        return '<table role="presentation" cellpadding="0" cellspacing="0" style="margin:14px 0;background:#f6f7fb;border-radius:10px;width:100%"><tr><td style="padding:14px 16px;font-size:14px;line-height:1.8;color:#2b3147">'
            .'<b>'.e(__('mail.when')).':</b> '.e($when).'<br><b>'.e(__('common.doctor')).':</b> '.e($a->doctor->name).($a->doctor->specialty ? ' ('.e($a->doctor->specialty).')' : '').'<br>'
            .'<b>'.e(__('common.type_label')).':</b> '.e(__('common.type.'.($a->type === 'online' ? 'online' : 'clinic'))).'<br>'
            .($a->reason ? '<b>'.e(__('mail.reason')).':</b> '.e($a->reason).'<br>' : '')
            .'</td></tr></table>';
    }

    public static function bookedForPatient(Appointment $a): self
    {
        $loc = self::loc($a, false);

        return Fmt::in($loc, function () use ($a, $loc) {
            $org = $a->doctor->organization;
            $html = '<p>'.e(__('mail.hi', ['name' => $a->name])).'</p><p>'.__('mail.booked.confirmed', ['clinic' => '<b>'.e($org->name).'</b>']).'</p>'.self::detailsTable($a)
                .'<p><a href="'.e(route('appointments.public', $a->token)).'" style="display:inline-block;background:'.e($org->brandColor()).';color:#fff;padding:11px 18px;border-radius:9px;text-decoration:none;font-weight:bold">'.e(__('mail.booked.button')).'</a></p>'
                .'<p style="font-size:13px;color:#646a85">'.e(__('mail.booked.footnote')).'</p>';
            $m = new self($org, __('mail.booked.subject', ['datetime' => Fmt::shortDateTime($a->starts_at), 'doctor' => $a->doctor->name]), $html);
            $m->ics = Ics::calendar(__('mail.ics.calendar'), [$a]);

            return $m->locale($loc);
        });
    }

    public static function bookedForDoctor(Appointment $a): self
    {
        $loc = self::loc($a, true);

        return Fmt::in($loc, function () use ($a, $loc) {
            $org = $a->doctor->organization;
            $html = '<p>'.e(__('mail.hello', ['name' => $a->doctor->name])).'</p><p>'.e(__('mail.doctor.new')).'</p>'.self::detailsTable($a)
                .'<p><b>'.e(__('common.patient')).':</b> '.e($a->name).'<br><b>'.e(__('common.phone')).':</b> '.e($a->phone).($a->email ? '<br><b>'.e(__('common.email')).':</b> '.e($a->email) : '').'</p>'
                .'<p><a href="'.e(route('appointments.index', ['date' => $a->starts_at->toDateString()])).'" style="color:'.e($org->brandColor()).';font-weight:bold">'.e(__('mail.doctor.open')).'</a></p>';
            $m = new self($org, __('mail.doctor.subject', ['name' => $a->name, 'datetime' => Fmt::shortDateTime($a->starts_at)]), $html);
            $m->ics = Ics::calendar(__('mail.ics.calendar'), [$a], true);

            return $m->locale($loc);
        });
    }

    public static function cancelled(Appointment $a, bool $forDoctor): self
    {
        $loc = self::loc($a, $forDoctor);

        return Fmt::in($loc, function () use ($a, $forDoctor, $loc) {
            $org = $a->doctor->organization;
            $html = '<p>'.e($forDoctor ? __('mail.cancelled.doctor') : __('mail.cancelled.patient', ['name' => $a->name])).'</p>'.self::detailsTable($a);
            $m = new self($org, __('mail.cancelled.subject', ['datetime' => Fmt::shortDateTime($a->starts_at)]), $html);
            $m->ics = Ics::calendar(__('mail.ics.calendar'), [$a], $forDoctor);

            return $m->locale($loc);
        });
    }

    public static function reminder(Appointment $a): self
    {
        $loc = self::loc($a, false);

        return Fmt::in($loc, function () use ($a, $loc) {
            $org = $a->doctor->organization;
            $html = '<p>'.e(__('mail.hi', ['name' => $a->name])).'</p><p>'.__('mail.reminder.text', ['clinic' => '<b>'.e($org->name).'</b>']).'</p>'.self::detailsTable($a)
                .'<p><a href="'.e(route('appointments.public', $a->token)).'" style="color:'.e($org->brandColor()).';font-weight:bold">'.e(__('mail.reminder.link')).'</a></p>';

            return (new self($org, __('mail.reminder.subject', ['datetime' => Fmt::shortDateTime($a->starts_at)]), $html))->locale($loc);
        });
    }
}
