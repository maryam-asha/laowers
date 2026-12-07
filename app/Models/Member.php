<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;


class Member extends Model
{
    use HasFactory, SoftDeletes;

    protected $primaryKey = 'id';

    protected $fillable = [
        'position_id',
        'type',
        'council_id',
        'status',
        'name_ar',
        'name_en',
        'name_tr',
        'level_ar',
        'level_en',
        'level_tr',
        'email',
        'phone',
        'image',
        'member_at',
        'description_ar',
        'description_en',
        'description_tr',
        'open',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    public function getImageAttribute()
    {
        if ($this->attributes['image'] != null) {
            return \env('BASE_URL') . Storage::url($this->attributes['image']);
        }
    }


    public function getPositionNameAttribute()
    {
        $language = in_array(\request()->header('language'), ['ar', 'en', 'tr']) ? \request()->header('language') : 'en';
        $name = 'name_' . $language;
        $position = $this->Position?->$name;
        unset($this->Position);
        return $position;
    }

    /** @noinspection PhpUnused */
    public function getNextIdAttribute()
    {
        return static::where('id', '>', $this->id)->where('open', true)->orderBy('id')->value('id');
    }

    /** @noinspection PhpUnused */
    public function getPrevIdAttribute()
    {
        return static::where('id', '<', $this->id)->where('open', true)->orderBy('id', 'desc')->value('id');
    }

    /** @noinspection PhpUnused */
    public function getNameAttribute()
    {
        $language = in_array(\request()->header('language'), ['ar', 'en', 'tr']) ? \request()->header('language') : 'en';
        return $this->attributes['name_' . $language];
    }

    /** @noinspection PhpUnused */
    public function getDescriptionAttribute()
    {
        $language = in_array(\request()->header('language'), ['ar', 'en', 'tr']) ? \request()->header('language') : 'en';
        return $this->attributes['description_' . $language];
    }

    /** @noinspection PhpUnused */
    public function getLevelAttribute()
    {
        $language = in_array(\request()->header('language'), ['ar', 'en', 'tr']) ? \request()->header('language') : 'en';

        return $this->attributes['level_' . $language] ?? null;
    }

    public function Position(): BelongsTo
    {
        return $this->belongsTo(Position::class, 'position_id');
    }

    public function Council(): BelongsTo
    {
        return $this->belongsTo(Council::class, 'council_id');
    }

    public function getTypeLabelAttribute(): ?string
    {
        $language = in_array(\request()->header('language'), ['ar', 'en', 'tr']) ? \request()->header('language') : 'en';
        $labels = [
            'member' => ['ar' => 'عضو', 'en' => 'Member', 'tr' => 'Üye'],
            'council' => ['ar' => 'عضو مجلس', 'en' => 'Council member', 'tr' => 'Kurul üyesi'],
            'committee' => ['ar' => 'عضو لجنة', 'en' => 'Committee member', 'tr' => 'Komite üyesi'],
        ];

        return $labels[$this->type][$language] ?? $this->type;
    }

    public function getStatusLabelAttribute(): ?string
    {
        if ($this->type !== 'council' || empty($this->status)) {
            return null;
        }

        $language = in_array(\request()->header('language'), ['ar', 'en', 'tr']) ? \request()->header('language') : 'en';
        $labels = [
            'current' => ['ar' => 'حالي', 'en' => 'Current', 'tr' => 'Güncel'],
            'former' => ['ar' => 'سابق', 'en' => 'Previous', 'tr' => 'Önceki'],
        ];

        return $labels[$this->status][$language] ?? $this->status;
    }

    public function toArray()
    {
        $routeName = \request()->route()?->getName();
        if ($routeName === 'get_members') {
            $this->makeHidden(['name_ar', 'name_en', 'name_tr', 'level_ar', 'level_en', 'level_tr', 'description_ar', 'description_en', 'description_tr', 'phone', 'email']);
            $this->appends = [
                'name', 'level', 'position_name', 'type_label', 'status_label'
            ];

        } elseif ($routeName === 'get_one_member_user') {
            $this->makeHidden(['name_ar', 'name_en', 'name_tr', 'level_ar', 'level_en', 'level_tr', 'description_ar', 'description_en', 'description_tr',]);
            $this->appends = [
                'name', 'level', 'description', 'position_name', 'next_id', 'prev_id', 'type_label', 'status_label'
            ];
        } elseif ($routeName === 'get_one_council_user') {
            $this->makeHidden([
                'name_ar', 'name_en', 'name_tr',
                'level_ar', 'level_en', 'level_tr',
                'description_ar', 'description_en', 'description_tr',
                'phone', 'email', 'type', 'council_id', 'open',
            ]);
            $this->appends = [
                'name', 'level', 'position_name', 'status_label',
            ];
        } elseif (in_array($routeName, ['get_one_member', 'get_one_council'], true)) {
            $this->appends = ['level', 'position_name', 'type_label', 'status_label'];
        } elseif ($routeName === 'search') {
            $this->makeHidden(['name_ar', 'name_en', 'name_tr', 'level_ar', 'level_en', 'level_tr', 'description_ar', 'description_en', 'description_tr', 'phone', 'email', 'position_id', 'image', 'member_at', 'open']);
            $this->appends = [
                'name'
            ];
        }
        return parent::toArray();// TODO: Change the autogenerated stub
    }


}
