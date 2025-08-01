<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
        // Regenerasi session untuk keamanan
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    return redirect()->route('login')->with('error', 'Email atau password salah!');
}

    public function logout()
    {
        Session::forget('is_admin');
        return redirect()->route('login');
    }
}
