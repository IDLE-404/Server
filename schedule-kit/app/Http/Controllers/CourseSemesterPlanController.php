<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CourseSemesterPlanController extends Controller
{

    public function create(){
        return view("head_teacher.plan.by_semester");
    }
}
