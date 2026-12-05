<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Category;
use App\Promotion;
use App\Product;

class CategoriesMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $categories = Category::all();
        $promotions = Promotion::all();
        $firstProducts = [];

        foreach ($categories as $category) {
            $firstProduct = Product::where('category_id', $category->id)->first();
            if ($firstProduct) {
                $firstProducts[$category->id] = $firstProduct;
            }
        }
        view()->share('categories', $categories);
        view()->share('promotions', $promotions);
        view()->share('firstProducts', $firstProducts);
        return $next($request);
    }
}