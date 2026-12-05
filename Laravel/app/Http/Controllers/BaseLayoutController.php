<?php

namespace App\Http\Controllers;

class BaseLayoutController extends Controller
{
    public function index()
    {
        return view('layouts.main_layout');
    }
}