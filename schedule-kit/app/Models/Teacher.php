<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Teacher extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'group_id',
        'full_name',
        'initials',
        'education_level',
        'is_curator',
    ];

    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    public function curricula()
    {
        return $this->hasMany(Curriculum::class);
    }

    

}
