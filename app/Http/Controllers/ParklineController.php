<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ParklineController extends Controller
{
    public function index()
    {
        return view('parkline');
    }
}
