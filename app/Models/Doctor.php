<?php

namespace App\Models;

use App\Models\Scopes\DoctorScope;
use Axcore\CoreSaas\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Doctor extends Model
{
    use BelongsToOrganization;

    public const DAYS = ['mon' => 'Monday', 'tue' => 'Tuesday', 'wed' => 'Wednesday', 'thu' => 'Thursday', 'fri' => 'Friday', 'sat' => 'Saturday', 'sun' => 'Sunday'];

    /** Translated weekday names keyed mon..sun. */
    public static function dayLabels(): array
    {
        return collect(array_keys(self::DAYS))->mapWithKeys(fn ($k) => [$k => __('common.day.'.$k)])->all();
    }

    protected $fillable = [
        'organization_id', 'user_id', 'slug', 'name', 'qualification', 'specialty', 'registration_no', 'bio', 'photo_path', 'phone',
        'languages', 'fee_cents', 'online_fee_cents', 'slot_minutes', 'accepts_clinic', 'accepts_online', 'working_hours', 'public', 'active',
    ];

    protected $casts = ['working_hours' => 'array', 'accepts_clinic' => 'boolean', 'accepts_online' => 'boolean', 'public' => 'boolean', 'active' => 'boolean'];

    protected static function booted(): void
    {
        static::addGlobalScope(new DoctorScope(DoctorScope::DOCTOR));
        static::creating(function (Doctor $d) {
            $d->calendar_token = $d->calendar_token ?: Str::random(32);
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function fee(): float
    {
        return $this->fee_cents / 100;
    }

    public function onlineFee(): float
    {
        return $this->online_fee_cents / 100;
    }

    public function photoUrl(): ?string
    {
        return $this->photo_path && Storage::disk('public')->exists($this->photo_path) ? Storage::disk('public')->url($this->photo_path) : null;
    }

    public function photoFile(): ?string
    {
        return $this->photo_path && Storage::disk('public')->exists($this->photo_path) ? Storage::disk('public')->path($this->photo_path) : null;
    }

    public static function uniqueSlug(string $name, ?int $ignore = null): string
    {
        $base = Str::slug($name) ?: 'doctor';
        $slug = $base;
        $i = 2;
        while (static::withoutGlobalScopes()->where('slug', $slug)->when($ignore, fn ($q) => $q->where('id', '!=', $ignore))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    /** Opening windows for a date, as [['09:00','13:00'], ...]. */
    public function windowsFor(Carbon $date): array
    {
        $key = array_keys(self::DAYS)[$date->dayOfWeekIso - 1];

        return array_values(array_filter($this->working_hours[$key] ?? [], fn ($w) => ! empty($w[0]) && ! empty($w[1])));
    }

    /** Free slots on a date, excluding booked ones and the past. */
    public function slotsFor(Carbon $date): array
    {
        $step = max(5, (int) $this->slot_minutes);
        $taken = $this->appointments()->whereDate('starts_at', $date->toDateString())
            ->whereNotIn('status', ['cancelled', 'no_show'])->get(['starts_at', 'ends_at']);
        $out = [];

        foreach ($this->windowsFor($date) as [$from, $to]) {
            $cursor = $date->copy()->setTimeFromTimeString($from);
            $end = $date->copy()->setTimeFromTimeString($to);
            while ($cursor->copy()->addMinutes($step)->lte($end)) {
                $slotEnd = $cursor->copy()->addMinutes($step);
                $busy = $taken->contains(fn ($a) => $cursor->lt($a->ends_at) && $slotEnd->gt($a->starts_at));
                if (! $busy && $cursor->gt(now()->addMinutes(10))) {
                    $out[] = $cursor->copy();
                }
                $cursor = $slotEnd;
            }
        }

        return $out;
    }

    /** Weekly opening hours as [translated day => "9:00 AM to 1:00 PM, ..." | "Closed"], in the current language's time style. */
    public function summaryHours(): array
    {
        $rows = [];
        foreach (self::dayLabels() as $k => $label) {
            $w = array_values(array_filter($this->working_hours[$k] ?? [], fn ($x) => ! empty($x[0]) && ! empty($x[1])));
            $rows[$label] = $w ? implode(', ', array_map(fn ($x) => __('common.time_range', ['from' => \App\Support\Fmt::time(Carbon::createFromFormat('H:i', $x[0])), 'to' => \App\Support\Fmt::time(Carbon::createFromFormat('H:i', $x[1]))]), $w)) : __('common.closed');
        }

        return $rows;
    }
}
