<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CurrentAcademicYearController extends Controller
{
    public function create(){
        return view("head_teacher.plan.current_year");
    }
}
