<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Setting extends Model
{
    use HasFactory, SoftDeletes;

    protected $primaryKey = 'id';

    protected $fillable = [
        'key',
        'type',
        'value',
    ];

    protected $hidden = [
        'type',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function getValueAttribute()
    {
        if ($this->attributes['key'] == 'logo'){
            return \env('BASE_URL').'/storage/'.$this->attributes['value'];
        }else{
            return $this->attributes['value'];
        }
    }


}
