<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function show()
    {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->is_admin ? 'admin.bookings.index' : 'rooms.index');
        }

        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ], [
            'login.required' => 'Введите логин.',
            'password.required' => 'Введите пароль.',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $home = Auth::user()->is_admin ? 'admin.bookings.index' : 'rooms.index';

            return redirect()->intended(route($home))->with('success', 'Вы успешно вошли!');
        }

        return back()
            ->withErrors([
                'login' => 'Неверный логин или пароль.',
            ])
            ->onlyInput('login');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
