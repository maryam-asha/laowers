<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Council extends Model
{
    use HasFactory, SoftDeletes;

    protected $primaryKey = 'id';

    protected $fillable = [
        'name_ar',
        'name_en',
        'name_tr',
        'start_date',
        'end_date',
        'open',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'open' => 'boolean',
    ];

    protected $appends = [
        'is_active',
        'name',
        'period_label',
    ];

    public function CouncilMembers(): HasMany
    {
        return $this->hasMany(Member::class, 'council_id')
            ->where('type', 'council')
            ->where('open', true)
            ->orderByRaw("CASE
                WHEN position_id = (SELECT id FROM positions WHERE name_en = 'Bar President' LIMIT 1) THEN 1
                WHEN position_id = (SELECT id FROM positions WHERE name_en = 'Secretary' LIMIT 1) THEN 2
                WHEN position_id = (SELECT id FROM positions WHERE name_en = 'Vice President' LIMIT 1) THEN 3
                ELSE 4
            END")
            ->orderBy('id');
    }

    public function President(): HasOne
    {
        return $this->hasOne(Member::class, 'council_id')
            ->where('type', 'council')
            ->whereHas('Position', function ($query) {
                $query->where('name_en', 'Bar President');
            });
    }

    public function Secretary(): HasOne
    {
        return $this->hasOne(Member::class, 'council_id')
            ->where('type', 'council')
            ->whereHas('Position', function ($query) {
                $query->where('name_en', 'Secretary');
            });
    }

    public function containsDate($date): bool
    {
        $day = Carbon::parse($date)->startOfDay();

        return $day->between(
            Carbon::parse($this->start_date)->startOfDay(),
            Carbon::parse($this->end_date)->startOfDay()
        );
    }

    public function hasEnded(): bool
    {
        return Carbon::today()->gt(Carbon::parse($this->end_date)->startOfDay());
    }

    public static function syncExpiredMemberStatuses(): void
    {
        Member::query()
            ->where('type', 'council')
            ->where('status', 'current')
            ->whereHas('Council', function ($query) {
                $query->whereDate('end_date', '<', Carbon::today()->toDateString());
            })
            ->update(['status' => 'former']);
    }

    public function getIsActiveAttribute(): bool
    {
        return $this->containsDate(Carbon::today());
    }

    public function getPeriodLabelAttribute(): string
    {
        $start = Carbon::parse($this->start_date)->toDateString();
        $end = Carbon::parse($this->end_date)->toDateString();

        return $start . ' - ' . $end;
    }

    public function getNameAttribute()
    {
        $language = in_array(\request()->header('language'), ['ar', 'en', 'tr']) ? \request()->header('language') : 'en';
        $key = 'name_' . $language;
        $stored = $this->attributes[$key] ?? null;

        if (!empty($stored)) {
            return $stored;
        }

        $labels = [
            'ar' => 'مجلس النقابة',
            'en' => 'Bar Council',
            'tr' => 'Baro Kurulu',
        ];

        return ($labels[$language] ?? $labels['en']) . ' (' . $this->period_label . ')';
    }

    public function toArray()
    {
        $routeName = \request()->route()?->getName();
        if (in_array($routeName, ['get_councils', 'get_one_council', 'get_one_council_user'], true)) {
            $this->makeHidden(['name_ar', 'name_en', 'name_tr']);
        }

        return parent::toArray();
    }
}
