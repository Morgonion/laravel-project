<?php

 namespace App\Http\Controllers;

 use App\Product;
 use Illuminate\Http\Request;

 class CartController extends Controller
 {
 public function index()
 {
     $cart = session()->get('cart', []);
     return view('client.cart', compact('cart'));
 }

 public function add(Request $request)
 {
     $request->validate([
         'product_id' => 'required|exists:products,id',
         'quantity' => 'required|integer|min:1|max:99',
     ]);

     $productId = $request->input('product_id');
     $quantity = $request->input('quantity');

     $cart = session()->get('cart', []);

     if (isset($cart[$productId])) {
           $newQuantity = $cart[$productId]['quantity'] + $quantity;
            if ($newQuantity > 99) {
              $newQuantity = 99;
              }
         $cart[$productId]['quantity'] = $newQuantity;

          $cart[$productId]['total_price'] = $cart[$productId]['quantity'] * $cart[$productId]['price'];
     } else {
         $product = Product::find($productId);
         $cart[$productId] = [
             'id' => $product->id,
             'name' => $product->name,
             'price' => $product->price,
             'quantity' => $quantity,
             'total_price' => $quantity * $product->price,
             'image' => $product->image,
         ];
     }

     session()->put('cart', $cart);

     return redirect()->back()->with('success', 'Товар добавлен в корзину!');
 }

     public function update(Request $request)
     {
         $request->validate([
             'product_id' => 'required|exists:products,id',
             'quantity' => 'required|integer|min:1|max:99',
         ]);
     
         $productId = $request->input('product_id');
         $quantity = $request->input('quantity');
         $cart = session()->get('cart', []);

         if (isset($cart[$productId])) {
             $cart[$productId]['quantity'] = $quantity;
             $cart[$productId]['total_price'] = $cart[$productId]['quantity'] * $cart[$productId]['price'];
         }
         session()->put('cart', $cart);
          return redirect()->back()->with('success', 'Количество товара обновлено!');
     }

     public function remove(Request $request)
     {
         $request->validate([
             'product_id' => 'required|exists:products,id',
         ]);
         $productId = $request->input('product_id');
         $cart = session()->get('cart', []);
         if(isset($cart[$productId])){
             unset($cart[$productId]);
         }
         session()->put('cart', $cart);
         return redirect()->back()->with('success', 'Товар удален из корзины!');
     }
 }
 ?>