<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Ecommerce extends Controller
{
    public function List_Car()
    {
        $mycar = ['Toyota', 'BMW', 'Mercedes', 'Kia'];

        return view('cars', compact('mycar'));
    }
}