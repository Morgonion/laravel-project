<?php

namespace App\Http\Controllers;
use App\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Page;
class CategoryController extends Controller
{
    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category = Category::create($validatedData);


        return redirect()->route('pages.create', ['category_id' => $category->id])->with('success', 'Категория добавлена, теперь добавьте страницу!');
    }

}


