<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $fillable = [
        'subject_index',
        'name',
        'credits',
        'hours',
        'module_id',
    ];

    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    public function curricula()
    {
        return $this->hasMany(Curriculum::class);
    }

    

}
