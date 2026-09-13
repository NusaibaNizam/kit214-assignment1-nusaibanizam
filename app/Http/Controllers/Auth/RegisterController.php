<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

/**
 * Handles new user registration.
 *
 * Passwords are hashed via Eloquent's 'hashed' cast (bcrypt+salt).
 * Full name / phone / address are encrypted at rest via the
 * EncryptedRsa cast (openssl_public_encrypt, private key outside webroot).
 */
class RegisterController extends Controller
{

    /**
    * GET /register — render the sign-up form.
    */
    public function show()
    {
        return view('auth.register');
    }

    /**
    * POST /register — validate inputs, create user, log them in,
    * regenerate the session (defeat session fixation), redirect to /home.
    */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:60|unique:users,name',
            'email' => 'required|email|max:120|unique:users,email',
            'full_name' => 'required|string|max:120',
            'phone' => 'required|string|max:20',
            'location' => 'required|string|max:120',
            'password' => [
                            'required',
                            'string',
                            'confirmed',
                            Password::min(12)->letters()->mixedCase()->numbers()->symbols(),
                        ],
        ]);

        $user = User::create($data);
        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->route('two-factor.setup');
    }
}
