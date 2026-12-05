<?php
namespace App\Http\Controllers;

use App\Category;
use App\Product;

class AdminController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $categories = Category::all();
        $products = Product::with('category')->get();

        return view('master.admin', compact('categories', 'products','user'));
    }
}