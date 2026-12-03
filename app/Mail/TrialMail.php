<?php

namespace App\Mail;

use App\Support\Fmt;
use Axcore\CoreSaas\Mail\BrandedMailable;
use Axcore\CoreSaas\Models\Organization;
use Carbon\CarbonInterface;

/** Trial lifecycle emails to the clinic owner: welcome, "3 days left", "trial ended". Branded with the clinic. */
class TrialMail extends BrandedMailable
{
    private static function button(Organization $org, string $url, string $label): string
    {
        return '<p><a href="'.e($url).'" style="display:inline-block;background:'.e($org->brandColor()).';color:#fff;padding:12px 20px;border-radius:9px;text-decoration:none;font-weight:bold">'.e($label).'</a></p>';
    }

    public static function welcome(Organization $org, string $ownerName, CarbonInterface $endsAt): self
    {
        return Fmt::in(Fmt::orgLocale($org), function () use ($org, $ownerName, $endsAt) {
            $steps = '';
            foreach (['step1', 'step2', 'step3'] as $s) {
                $steps .= '<li style="margin-bottom:4px">'.e(__('mail.trial.welcome.'.$s)).'</li>';
            }
            $html = '<p>'.e(__('mail.hi', ['name' => $ownerName])).'</p>'
                .'<p>'.__('mail.trial.welcome.intro', ['clinic' => '<b>'.e($org->name).'</b>', 'date' => '<b>'.e(Fmt::date($endsAt)).'</b>']).'</p>'
                .'<p><b>'.e(__('mail.trial.welcome.first')).'</b></p><ol style="padding-left:20px;margin:8px 0 16px">'.$steps.'</ol>'
                .self::button($org, route('login'), __('mail.trial.welcome.button'))
                .'<p style="font-size:13px;color:#646a85">'.e(__('mail.trial.welcome.foot')).'</p>';

            return (new self($org, __('mail.trial.welcome.subject'), $html))->locale(Fmt::orgLocale($org));
        });
    }

    /** @param  '3d'|'ended'  $kind */
    public static function reminder(Organization $org, string $ownerName, CarbonInterface $endsAt, string $kind): self
    {
        return Fmt::in(Fmt::orgLocale($org), function () use ($org, $ownerName, $endsAt, $kind) {
            $html = '<p>'.e(__('mail.hi', ['name' => $ownerName])).'</p>'
                .'<p>'.__('mail.trial.'.$kind.'.text', ['clinic' => '<b>'.e($org->name).'</b>', 'date' => '<b>'.e(Fmt::date($endsAt)).'</b>']).'</p>'
                .self::button($org, route('billing.index'), __('mail.trial.choose_plan'))
                .'<p style="font-size:13px;color:#646a85">'.e(__('mail.trial.'.$kind.'.foot')).'</p>';

            return (new self($org, __('mail.trial.'.$kind.'.subject'), $html))->locale(Fmt::orgLocale($org));
        });
    }
}
