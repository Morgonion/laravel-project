<?php

namespace App\Http\Controllers;

use App\Promotion;
use Illuminate\Http\Request;

class PromoController extends Controller
{
    public function index()
    {
        $promotions = Promotion::all();
        return view('lists.index', compact('promotions'));
    }
    public function show($slug)
    {
      $promotion = Promotion::where('slug', $slug)->firstOrFail();
      return view('lists.promo_show', compact('promotion'));
    }
}