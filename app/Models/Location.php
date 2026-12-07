<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    use HasFactory;

    protected $primaryKey = 'id';

    protected $fillable = [
        'name_ar',
        'name_en',
        'name_tr'
    ];

    protected $appends = [
        'name'
    ];

    protected $hidden = [
        'name_ar',
        'name_en',
        'name_tr',
        'created_at',
        'updated_at',
    ];

    /** @noinspection PhpUnused */
    public function getNameAttribute()
    {
        $language = in_array(\request()->header('language'), ['ar', 'en', 'tr']) ? \request()->header('language') : 'en';
        return $this->attributes['name_' . $language];
    }


    public function Posts(): HasMany
    {
        return $this->hasMany(Post::class, 'location_id');
    }
}
