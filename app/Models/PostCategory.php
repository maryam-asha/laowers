<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PostCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $appends = ['category_name'];

    protected $fillable = [
        'post_id',
        'category_id'
    ];

    protected $hidden = [
        'post_id',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    public function getCategoryNameAttribute()
    {
        $language = in_array(\request()->header('language'),['ar','en','tr']) ? \request()->header('language') : 'en';
        $key = 'name_'.$language;
        $name = $this->Category?->$key;
        unset($this->Category);
        return $name;
    }

    public function Post(): BelongsTo
    {
        return $this->belongsTo(Post::class, 'post_id');
    }


    public function Category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

}
