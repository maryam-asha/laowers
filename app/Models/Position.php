<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Position extends Model
{
    use HasFactory;

    protected $primaryKey = 'id';

    protected $fillable = [
        'name_ar',
        'name_en',
        'name_tr',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    protected $appends = [
        'name',
    ];

    public function getNameAttribute()
    {
        $language = in_array(\request()->header('language'), ['ar', 'en', 'tr']) ? \request()->header('language') : 'en';

        return $this->attributes['name_' . $language];
    }

    public function Members(): HasMany
    {
        return $this->hasMany(Member::class, 'position_id');
    }
}
