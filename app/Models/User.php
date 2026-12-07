<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Traits\FileTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;


class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, FileTrait,SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'google_id',
        'name',
        'email',
        'image',
        'open'
    ];


    protected $hidden = [
        'updated_at',
        'deleted_at',
    ];

    public function Comments(): HasMany
    {
        return $this->hasMany(Comment::class, 'user_id');
    }

    public function Notes(): HasMany
    {
        return $this->hasMany(Note::class, 'user_id');
    }

    /** @noinspection PhpUnused */
    public function UserAnswers(): HasMany
    {
        return $this->hasMany(UserAnswer::class, 'user_id');
    }
}
