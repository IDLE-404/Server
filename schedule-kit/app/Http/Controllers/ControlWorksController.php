<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ControlWorksController extends Controller
{
    public function create(){
        return view("head_teacher.plan.control_works");
    }
}
