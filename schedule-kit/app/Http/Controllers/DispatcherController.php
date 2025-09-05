<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DispatcherController extends Controller
{
    public function main(){
        return view("dispatcher_kabinet");
    }
}
