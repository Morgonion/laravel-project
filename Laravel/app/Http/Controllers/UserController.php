<?php

namespace App\Http\Controllers;

use App\User;
use App\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
          if (!auth()->check()) {
              return redirect()->route('login');
           }
    
           $userId = auth()->id();
           $user = User::find($userId);
    
          if (!$user) {
              return redirect('/')->with('error', 'Пользователь не найден');
          }
        $perPage = $request->input('per_page', 5);
         $orders = Order::where('user_id', $userId)->paginate($perPage)->withQueryString();

       return view('client.profile', compact('user', 'orders'));
    }

     public function showChangePasswordForm()
    {
        return view('client.change-password');
    }

    public function updatePassword(Request $request)
    {
       $request->validate([
            'current_password' => 'required',
            'password' => 'required|confirmed|min:8',
        ]);

         $user = auth()->user();
        if (!Hash::check($request->current_password, $user->password)) {
          return back()->with('error', 'Неверный текущий пароль!');
         }
         $user->password = Hash::make($request->password);
        $user->save();
       return redirect()->route('client.change-password')->with('success', 'Пароль успешно изменен!');
    }
   public function editProfile()
    {
       return view('client.edit-profile');
    }

   public function updateProfile(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255',
           'email' => 'required|string|email|max:255|unique:users,email,' . auth()->id(),
        ]);

        $user = auth()->user();
        $user->username = $request->input('username');
        $user->email = $request->input('email');
        $user->phone = $request->input('phone');
        $user->address = $request->input('address');
       $user->save();
       return redirect()->route('profile')->with('success', 'Профиль успешно обновлен!');
    }
}