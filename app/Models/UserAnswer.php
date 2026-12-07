<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class
UserAnswer extends Model
{
    use HasFactory;

    protected $primaryKey = 'id';

    protected $fillable = [
        'user_id',
        'question_id',
        'answer_id',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    public function User(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id')->withTrashed();
    }

    public function Question(): BelongsTo
    {
        return $this->belongsTo(Question::class, 'question_id');
    }

    public function Answer(): BelongsTo
    {
        return $this->belongsTo(Answer::class, 'answer_id');
    }
}
