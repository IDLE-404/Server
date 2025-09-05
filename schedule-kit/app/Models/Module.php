<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    protected $fillable = [
        'module_index',
        'name',
        'credits',
        'hours',
        'type',
        'specialty_id',
    ];

    public function specialty()
    {
        return $this->belongsTo(Specialty::class);
    }

    public function subjects()
    {
        return $this->hasMany(Subject::class);
    }

    public function curricula()
    {
        return $this->hasMany(Curriculum::class);
    }

    public function curriculums()
    {
        return $this->hasMany(Curriculum::class);
    }

}
