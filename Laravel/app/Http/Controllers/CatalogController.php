<?php

namespace App\Http\Controllers;

use App\Category;
use App\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CatalogController extends Controller
{

    public function index()
    {
        $categories = Category::with('products')->get();
        $user = auth()->user();

        return view('catalog.index', compact('categories', 'user'));
    }

    public function category($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $products = $category->products;
        $user = auth()->user();

        return view('catalog.category', compact('category', 'products', 'user'));
    }


    public function showProduct($categorySlug, $slug)
    {
        $category = Category::where('slug', $categorySlug)->firstOrFail();
        $product = Product::where('slug', $slug)->firstOrFail();

        return view('catalog.product', compact('product', 'category'));
    }


    public function showAddCategoryForm()
    {
        return view('catalog.add-category');
    }

    // Добавить категорию
    public function addCategory(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:categories,slug',
        ]);

        $category = new Category();
        $category->fill($validatedData);
        $category->save();

        return redirect()->route('admin.index')->with('success', 'Категория успешно добавлена!');
    }

    // Удалить категорию
    public function deleteCategory($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->route('admin.index')->with('success', 'Категория успешно удалена!');
    }
}
