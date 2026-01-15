<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class AuthCon extends Controller
{
    public function showRegister()
    {
        return view('register');
    }

    // Register user
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect('/')->with('success', 'Registration successful!');
    }

    // Show login page
    public function showLogin()
    {
        if (Auth::guard('web')->check()) {
            return redirect('/dashboard'); // leader
        }

        if (Auth::guard('member')->check()) {
            return redirect('/member/dashboard');
        }

        return view('login');
    }

    // Login user
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Leader login
        if (Auth::guard('web')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect('/dashboard');
        }

        // Member login
        if (Auth::guard('member')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect('/member/dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials',
        ]);
    }


    // Logout
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        Auth::guard('member')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }}

