<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Semester extends Model
{
    protected $fillable = [
        'curriculum_id',
        'number_semester',
        'weeks_count',
        'weekly_hours',
        'total_hours',
        'theoretical_hours',
        'lab_practical_hours',
        'of_which_term_paper_project',
        'project_paper_review',
        'internship',
        'consultations',
        'exams',
        'coursework',
        'start_date',
        'end_date',
    ];

    protected $casts = [
        'weeks_count' => 'decimal:1',
        'weekly_hours' => 'decimal:1',
        'total_hours' => 'decimal:1',
        'theoretical_hours' => 'decimal:1',
        'lab_practical_hours' => 'decimal:1',
        'of_which_term_paper_project' => 'decimal:1',
        'project_paper_review' => 'decimal:1',
        'internship' => 'decimal:1',
        'consultations' => 'decimal:1',
        'exams' => 'decimal:1',
        'coursework' => 'decimal:1',
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    // ✅ belongsTo, а не hasMany
    public function curriculum()
    {
        return $this->belongsTo(Curriculum::class);
    }

    // ✅ вычисляемое поле (не хранится в БД)
    public function getHoursBySemesterAttribute(): float
    {
        return (float) ($this->weeks_count * $this->weekly_hours);
    }
}
