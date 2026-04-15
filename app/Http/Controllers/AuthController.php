<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
    $request->session()->regenerate();
    
    $user = Auth::user();
    if ($user->role == 'admin') {
        return redirect('/admin/dashboard');
    } else {
        return redirect('/staff/lending');
    }
}

    return back()->withErrors(['email' => 'Email atau password salah.']);
    }

// Tambahkan fungsi logout sekalian
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
