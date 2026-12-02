<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

/** Date range picked on accounting pages and reused by their exports. */
final class Period
{
    public const OPTIONS = [
        'this_month' => 'This month',
        'last_month' => 'Last month',
        'last_3_months' => 'Last 3 months',
        'this_year' => 'This year',
        'all' => 'All time',
    ];

    private function __construct(public string $key, public ?Carbon $from, public ?Carbon $to)
    {
    }

    public static function fromRequest(Request $request, string $default = 'this_month'): self
    {
        $key = array_key_exists((string) $request->query('period'), self::OPTIONS) ? (string) $request->query('period') : $default;
        $now = now();

        return match ($key) {
            'last_month' => new self($key, $now->copy()->subMonthNoOverflow()->startOfMonth(), $now->copy()->subMonthNoOverflow()->endOfMonth()),
            'last_3_months' => new self($key, $now->copy()->subMonthsNoOverflow(2)->startOfMonth(), $now->copy()->endOfMonth()),
            'this_year' => new self($key, $now->copy()->startOfYear(), $now->copy()->endOfYear()),
            'all' => new self($key, null, null),
            default => new self('this_month', $now->copy()->startOfMonth(), $now->copy()->endOfMonth()),
        };
    }

    public function label(): string
    {
        if (! $this->from) {
            return __('common.period.all');
        }

        return __('accounting.period_range', ['label' => __('common.period.'.$this->key), 'from' => Fmt::date($this->from), 'to' => Fmt::date($this->to)]);
    }

    /** Translated option labels keyed like OPTIONS (for tabs and selects). */
    public static function optionLabels(): array
    {
        return collect(array_keys(self::OPTIONS))->mapWithKeys(fn ($k) => [$k => __('common.period.'.$k)])->all();
    }

    /** Applies the range to a query on the given date column. */
    public function apply($query, string $column)
    {
        return $this->from ? $query->whereBetween($column, [$this->from->toDateString(), $this->to->toDateString()]) : $query;
    }
}
