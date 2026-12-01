<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials) && Auth::user()->role == 'admin') {
            $request->session()->regenerate();

            return redirect('/admin');
        }

        Auth::logout();

        return redirect('/')->with('error', 'Username atau password salah');
    }
}
