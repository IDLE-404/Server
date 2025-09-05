<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HeadTeacherController extends Controller
{
    public function main(){
        return view("head_teacher.dashboard");
    }

}
