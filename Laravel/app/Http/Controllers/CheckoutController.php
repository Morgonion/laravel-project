<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Order;
use App\OrderItem;

class CheckoutController extends Controller
{
     public function index()
    {
        $cart = session()->get('cart', []);
        $clientData = session()->get('client_data', []);
        return view('checkout.index', compact('cart', 'clientData'));
    }

   public function place(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'address' => 'required',
            'phone' => 'required',
        ]);
        $cart = session()->get('cart', []);
         if (empty($cart)){
            return redirect()->route('cart.index')->with('error', 'Ваша корзина пуста!');
         }

          session()->put('client_data', [
             'name' => $request->input('name'),
             'address' => $request->input('address'),
             'phone' => $request->input('phone'),
         ]);
       

        $order = new Order();
        $order->name = $request->input('name');
        $order->address = $request->input('address');
        $order->phone = $request->input('phone');
        $order->total_price = array_sum(array_column($cart, 'total_price'));
          if(auth()->check()){
            $order->user_id = auth()->id();
          }
        $order->save();
        
         foreach ($cart as $item) {
            $orderItem = new OrderItem();
            $orderItem->user_id = auth()->id();
            $orderItem->order_id = $order->id;
            $orderItem->product_id = $item['id'];
            $orderItem->quantity = $item['quantity'];
            $orderItem->price = $item['price'];
            $orderItem->total_price = $item['total_price'];
            $orderItem->save();
        }

        session()->forget('cart');
       return redirect()->route('checkout.success', ['orderId' => $order->id])->with('success', 'Заказ успешно оформлен!');
    }
    
     public function success(Request $request)
    {
        $orderId = $request->query('orderId');
        return view('checkout.success', compact('orderId'));
    }
}