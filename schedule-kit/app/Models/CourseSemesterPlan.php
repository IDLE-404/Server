<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CourseSemesterPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'curriculum_id',
        'exams',
        'pass',
        'coursework',
    ];

    
    public function curriculum()
    {
        return $this->hasMany(Curriculum::class);
    }

}
