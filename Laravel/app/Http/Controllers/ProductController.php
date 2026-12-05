<?php

namespace App\Http\Controllers;
use App\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use App\Category;
class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('products.index', ['products' => $products]);
    }

    public function show($id)
    {
         $product = Product::findOrFail($id);
         return view('products.show', ['product' => $product]);
    }
    


    public function showAddProductForm()
    {
        $categories = Category::all(); 
        return view('product.add-product', compact('categories'));
    }


    public function addProduct(Request $request)
    {
        $validatedData = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:products,slug',
            'brand' => 'required|string|max:255',
            'form' => 'required|string|max:255',
            'dosage' => 'required|string|max:255',
            'expiration_date' => 'date',
            'inside' => 'required|string',
            'manufacturer' => 'required|string|max:255',
            'country_manufacturer' => 'required|string|max:255',
            'active_substance' => 'required|string|max:255',
            'instruction' => 'required|string',
            'contraindications' => 'required|string',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
    
        $product = new Product();
        $product->fill($validatedData);
    
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = uniqid() . '_' . $image->getClientOriginalName();
            $image->move(public_path('assets/img/product'), $imageName);
            $product->image = '/assets/img/product/' . $imageName;
        }
    
        $product->save();
    
        return redirect()->route('admin.index')->with('success', 'Продукт успешно добавлен!');
    }


    public function deleteProduct($id)
    {
        $product = Product::findOrFail($id);

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.index')->with('success', 'Продукт успешно удален!');
    }
}
