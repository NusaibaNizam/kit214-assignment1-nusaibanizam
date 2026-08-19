<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Handles session authentication for existing users.
 *
 * Uses Laravel's Auth::attempt() which delegates to
 * PHP's password_verify() (bcrypt) — constant-time compare.
 */
class LoginController extends Controller
{
    /**
     * GET /login — render the login form.
     */
    public function show()
    {
        return view('auth.login');
    }

    /**
     * POST /login — validate credentials and start the session.
     *
     * On success: rotate the session ID (session-fixation defence)
     * and redirect the user to wherever they were headed (or /home).
     *
     * On failure: return with a generic "Login incorrect" error.
     * The wording is deliberately identical for "unknown email" and
     * "wrong password" to prevent username enumeration.
     */
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        if(Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('home'));
        }

        return back()->withErrors(['email' => 'Login incorrect'])->onlyInput('email');
    }

    /**
     * POST /logout — end the session cleanly.
     *
     * invalidate()      — wipe all session data
     * regenerateToken() — issue a fresh CSRF token so a stale one can't be reused
     */
    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
