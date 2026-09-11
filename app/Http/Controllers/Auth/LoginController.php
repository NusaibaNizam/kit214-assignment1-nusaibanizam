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
        $request->attributes->set('access_allowed', false);
        $request->attributes->set('access_event', 'login_validation_failed');
        $request->attributes->set(
            'access_reason',
            'Login form validation failed'
        );

        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->attributes->set('access_allowed', true);
            $request->attributes->set('access_event', 'login_success');
            $request->attributes->set(
                'access_reason',
                'Credentials accepted'
            );

            $request->session()->regenerate();

            $user = Auth::user();
            $request->session()->forget([
                'two_factor_pending_user_id',
                'two_factor_passed',
            ]);
            
            if ($user->two_factor_confirmed_at) {
                $pendingUserId = $user->id;
                Auth::logout();
                $request->session()->put(
                    'two_factor_pending_user_id',
                    $pendingUserId
                );
                return redirect()->route('two-factor.challenge');
            }

            $request->session()->put('two_factor_passed', false);

            return redirect()->intended(route('home'));
        }

        $request->attributes->set('access_allowed', false);
        $request->attributes->set('access_event', 'login_failed');
        $request->attributes->set(
            'access_reason',
            'Invalid username or password'
        );
        return back()
            ->withErrors(['email' => 'Login incorrect'])
            ->onlyInput('email');
    }

    /**
     * POST /logout — end the session cleanly.
     *
     * invalidate()      — wipe all session data
     * regenerateToken() — issue a fresh CSRF token so a stale one can't be reused
     */
    public function destroy(Request $request)
    {
        $request->attributes->set('access_allowed', true);
        $request->attributes->set('access_event', 'logout');
        $request->attributes->set(
            'access_reason',
            'User logged out'
        );

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
