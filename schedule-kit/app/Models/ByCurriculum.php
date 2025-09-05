<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ByCurriculum extends Model
{
    protected $fillable = [
        'curriculum_id',
        'credits',
        'total_hours',
        'theory_hours',
        'lab_practical_hours',
        'coursework',
        'internship',
    ];


    public function curriculum()
    {
        return $this->hasMany(Curriculum::class);
    }
}
