<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicCalendar extends Model
{
    protected $fillable = [
        'group_id',
        'specialty_id',
        'week_start',
        'week_end',
        'code',
        'type',
        'subject_id',
    ];
}