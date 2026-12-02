<?php

namespace App\Support;

use Axcore\CoreSaas\Support\Pdf;
use Axcore\CoreSaas\Support\Tenant;

final class Money
{
    public static function format(float $amount, ?string $currency = null): string
    {
        return Pdf::money($amount, $currency ?? (Tenant::current()?->currency ?: 'USD'));
    }

    public static function symbol(?string $currency = null): string
    {
        $currency = strtoupper($currency ?? (Tenant::current()?->currency ?: 'USD'));

        return ['USD' => '$', 'EUR' => '€', 'GBP' => '£'][$currency] ?? $currency.' ';
    }

    /** Round "nice" axis maximum and step for charts. */
    public static function niceScale(float $max, int $ticks = 4): array
    {
        if ($max <= 0) {
            return ['max' => $ticks, 'step' => 1];
        }

        $raw = $max / $ticks;
        $mag = 10 ** floor(log10($raw));
        $norm = $raw / $mag;
        $nice = $norm <= 1 ? 1 : ($norm <= 2 ? 2 : ($norm <= 2.5 ? 2.5 : ($norm <= 5 ? 5 : 10)));
        $step = $nice * $mag;

        return ['max' => $step * $ticks, 'step' => $step];
    }

    public static function short(float $value): string
    {
        $abs = abs($value);

        return match (true) {
            $abs >= 1_000_000 => round($value / 1_000_000, 1).'M',
            $abs >= 1_000 => round($value / 1_000, 1).'k',
            default => (string) round($value),
        };
    }
}
