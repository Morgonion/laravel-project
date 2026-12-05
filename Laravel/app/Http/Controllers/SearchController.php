<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Category;
use App\Product;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('query');

        // Поиск по товарам
        $products = Product::where('name', 'like', "%$query%")
            ->orWhere('description', 'like', "%$query%")
            ->get();

        // Поиск по категориям
        $categories = Category::where('name', 'like', "%$query%")->get();

        return view('search.search-results', compact('products', 'categories', 'query'));
    }
}
