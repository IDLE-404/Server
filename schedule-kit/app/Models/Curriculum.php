<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Curriculum extends Model
{
    use SoftDeletes;

   protected $fillable = [
        'specialty_id',
        'group_id',
        'module_id',
        'subject_id',
        'teacher_id',
        'control_work_hours',
        'hours_by_year',
        'period_start_year',
        'period_end_year',
    ];

    protected $casts = [
        'period_start_year' => 'date',
        'period_end_year'   => 'date',
    ];

    public function specialty()
    {
        return $this->belongsTo(Specialty::class);
    }

    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function courseSemesterPlan()
    {
        return $this->hasOne(CourseSemesterPlan::class);
    }

    public function byCurriculum()
    {
        return $this->hasOne(ByCurriculum::class);
    }

    public function currentAcademicYear()
    {
        return $this->hasOne(CurrentAcademicYear::class);
    }

    public function semesters()
    {
        return $this->hasMany(Semester::class);
    }


}
