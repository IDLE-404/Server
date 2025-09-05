<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Specialty extends Model
{
    protected $fillable = [
        'specialty_index',
        'specialty_name',
        'qualification_index',
        'qualification_name',
        'duration_months',
        'code',
    ];

    public function curricula()
    {
        return $this->hasMany(Curriculum::class);
    }

    public function groups()
    {
        return $this->hasMany(Group::class);
    }

    public function modules()
    {
        return $this->hasMany(Module::class);
    }
    
    public function curriculums()
    {
        return $this->hasMany(Curriculum::class);
    }

}
