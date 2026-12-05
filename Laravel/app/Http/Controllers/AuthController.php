<?php

namespace App\Http\Controllers;

use Validator;
use App\User;
use App\Order;
use Auth;
use Illuminate\Validation\Rules\Password;
use Hash;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function registration(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()],
        ], [
            'email.unique' => 'Аккаунт с таким email уже существует.'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);
        $orders = [];
        return view('client.profile', compact('orders'));
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');
        $user = User::where('email', $credentials['email'])->first();

        if ($user) {
            if (Auth::attempt($credentials)) {
               $user = Auth::user();
                $orders = Order::where('user_id', $user->id)->get();
               return view('client.profile', compact('orders'));
           } else {
             return redirect()->back()->withErrors(['password' => 'Неправильный пароль.'])->withInput();
           }
        } else {
            return redirect()->back()->withErrors(['email' => 'Пользователь с таким email не найден.'])->withInput();
        }

    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}