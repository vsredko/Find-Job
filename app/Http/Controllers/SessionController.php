<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class SessionController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $attributes = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required']
        ]);

        $executed = RateLimiter::attempt(
            $_SERVER['REMOTE_ADDR'], //request()->ip()
            $perMinute = 3,
            function(){}
        );

        if(! $executed) {
            throw ValidationException::withMessages([
                 'Too many attempts. Try again later',
            ]);
        }

        if(! Auth::attempt($attributes)) {
            throw ValidationException::withMessages([
                'email' => 'The provided credentials do not match our records.',
            ]);
        }

        request()->session()->regenerate();

        return redirect()->intended('/'); // maybe not work
    }

    public function destroy()
    {
        Auth::logout();

        return redirect('/login');
    }
}
