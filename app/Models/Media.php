<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    use HasFactory, SoftDeletes;

    protected $primaryKey = 'id';

    protected $fillable = [
        'post_id',
        'media_type',
        'media',
    ];

    protected $hidden = [
        'post_id',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    /** @noinspection PhpUnused */
    public function getMediaAttribute()
    {
        return \env('BASE_URL').Storage::url($this->attributes['media']);
    }

    public function Post(): BelongsTo
    {
        return $this->belongsTo(Post::class, 'post_id');
    }
}
