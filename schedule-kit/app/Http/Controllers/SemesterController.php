<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SemesterController extends Controller
{
   public function create(){
        return view("head_teacher.plan.semester");
    }
}
