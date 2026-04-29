<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SchoolController extends Controller
{
     public function studentInfo($name, $age, $degree)
    {
        return "Name is $name, Age is $age Years, Degree is $degree";
    }
}//
