<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthenticatedSessionController extends Controller
{
    /**
     * Show the login form (GET request)
     */
    public function create()
    {
        return view('auth.login');  // ← yeh line missing thi
    }

    /**
     * Handle an incoming authentication request (POST request)
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        $request->session()->regenerate();

        // Custom redirect logic after successful login
        if (Auth::user()->usertype === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->intended(route('home')); // normal user → home page
    }

    /**
     * Destroy an authenticated session (Logout)
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/admin');  // ← logout ke baad admin login page
    }
}