<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Note extends Model
{
    use HasFactory;

    protected $primaryKey = 'id';

    protected $fillable = [
        'user_id',
        'phone',
        'subject',
    ];

    protected $appends = [
        'user_name',
        'user_email',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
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
        $user_name = $this->User?->name;
        unset($this->User);
        return $user_name;
    }

    /** @noinspection PhpUnused */
    public function getUserEmailAttribute()
    {
        $user_email = $this->User?->email;
        unset($this->User);
        return $user_email;
    }


    public function User(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id')->withTrashed();
    }
}
