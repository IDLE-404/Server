<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Group extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'specialty_id',
        'student_count',
        'code',
        'year',
    ];

    public function specialty()
    {
        return $this->belongsTo(Specialty::class);
    }

    public function curricula()
    {
        return $this->hasMany(Curriculum::class);
    }

    public function teachers()
    {
        return $this->hasMany(Teacher::class);
    }

    
}
