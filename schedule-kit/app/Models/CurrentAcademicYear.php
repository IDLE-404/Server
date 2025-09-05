<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CurrentAcademicYear extends Model
{
    protected $fillable = [
        'curriculum_id',
        'total_hours',
        'theoretical_hours',
        'lab_practical_hours',
        'coursework',
        'internship',
    ];


    public function curriculum()
    {
        return $this->hasMany(Curriculum::class);
    }
}
