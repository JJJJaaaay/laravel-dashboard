<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Basic admin credentials (you can change these later or store in DB)
        if ($request->email === 'admin@gmail.com' && $request->password === '123') {
            session(['is_admin' => true]);
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['Invalid admin credentials.']);
    }

    public function dashboard()
    {
        // Only allow access if admin is logged in
        if (!session('is_admin')) {
            return redirect()->route('admin.login')->withErrors(['Please log in first.']);
        }

        return view('admin.dashboard');
    }

    public function logout()
    {
        session()->forget('is_admin');
        return redirect()->route('admin.login');
    }
}
