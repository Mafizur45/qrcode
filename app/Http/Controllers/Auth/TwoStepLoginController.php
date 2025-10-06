<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;


class TwoStepLoginController extends Controller
{
     public function showEmailForm()
    {
        return view('auth.login-email');
    }

    public function submitEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ]);

        // Store email in session
        session(['email' => $request->email]);

        return redirect()->route('login.password.form');
    }

    public function showPasswordForm()
    {
        if (!session('email')) {
            return redirect()->route('login');
        }

        return view('auth.login-password');
    }

    public function submitPassword(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, true)) {
            // Authenticated
            $request->session()->regenerate();
            return redirect()->intended('/home');
        }

        return back()->withErrors([
            'password' => 'Incorrect password.',
        ]);
    }
}


