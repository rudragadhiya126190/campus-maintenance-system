<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Login form page dikhane ke liye
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Login process handle karne ke liye
    public function login(Request $request)
    {
        // 1. Form validation
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->boolean('remember');

        // 2. Credentials check
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Sirf ye specific email Admin Dashboard par jaayega
            if ($user->role === 'admin' && strtolower($user->email) === 'rudragadhiya1811@gmail.com') {
                return redirect()->intended(route('admin.dashboard'));
            }

            // Normal students Dashboard par jayenge
            return redirect()->intended(route('dashboard'));
        }

        // 3. Agar credentials galat ho
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    // Logout handle karne ke liye
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logged out successfully.');
    }
}