<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Comment extends Model
{
    use HasFactory, SoftDeletes;

    protected $primaryKey = 'id';

    protected $appends = ['user_name', 'user_email', 'user_image'];

    protected $fillable = [
        'user_id',
        'post_id',
        'comment',
    ];

    protected $hidden = [
        'post_id',
        'updated_at',
        'deleted_at'
    ];

    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope('orderByCreatedAt', function ($query) {
            $query->orderBy('created_at', 'desc');
        });
    }


    /** @noinspection PhpUnused */
    public function getUserNameAttribute()
    {
        $name = $this->User?->name;
        unset($this->User);
        return $name;
    }

    /** @noinspection PhpUnused */
    public function getUserEmailAttribute()
    {
        $email = $this->User?->email;
        unset($this->User);
        return $email;
    }

    /** @noinspection PhpUnused */
    public function getUserImageAttribute()
    {
        $image = $this->User?->image;
        unset($this->User);
        return $image;
    }

    public function User(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id')->withTrashed();
    }

    public function Post(): BelongsTo
    {
        return $this->belongsTo(Post::class, 'post_id');
    }

}
