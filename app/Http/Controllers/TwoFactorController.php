<?php

namespace App\Http\Controllers;

use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use PragmaRX\Google2FA\Google2FA;
use App\Models\User;

class TwoFactorController extends Controller
{
    public function challenge()
    {
        if (! session()->has('two_factor_pending_user_id')) {
            abort(403);
        }

        return view('two-factor.challenge');
    }

    public function verifyChallenge(Request $request)
    {
        $validated = $request->validate([
            'code' => [
                'required',
                'digits:6',
            ],
        ]);

        $pendingUserId = session('two_factor_pending_user_id');

        if (! $pendingUserId) {
            abort(403);
        }

        $user = User::find($pendingUserId);

        if (! $user || ! $user->two_factor_secret) {
            abort(403);
        }

        $google2fa = new Google2FA();

        $valid = $google2fa->verifyKey(
            $user->two_factor_secret,
            $validated['code']
        );

        if (! $valid) {
            return back()
                ->withInput()
                ->withErrors([
                    'code' =>
                    'That authenticator code is incorrect. '
                        . 'Please try the current code again.',
                ]);
        }

        Auth::login($user);

        $request->session()->forget(
            'two_factor_pending_user_id'
        );

        $request->session()->regenerate();

        $request->session()->put(
            'two_factor_passed',
            true
        );

        return redirect()->intended(route('home'));
    }

    public function recovery()
    {
        if (! session()->has('two_factor_pending_user_id')) {
            abort(403);
        }

        return view('two-factor.recovery');
    }

    public function verifyRecovery(Request $request)
    {
        $validated = $request->validate([
            'recovery_code' => [
                'required',
                'string',
                'min:10',
                'max:64',
            ],
        ]);

        $pendingUserId = session('two_factor_pending_user_id');

        if (! $pendingUserId) {
            abort(403);
        }

        $user = User::find($pendingUserId);

        if (! $user || ! is_array($user->recovery_codes)) {
            return back()->withErrors([
                'recovery_code' =>
                'No recovery codes are available for this account.',
            ]);
        }

        $enteredCode = strtoupper(
            str_replace(
                [' ', '-'],
                '',
                $validated['recovery_code']
            )
        );

        $remainingCodes = $user->recovery_codes;
        $matched = false;

        foreach ($remainingCodes as $index => $hashedCode) {
            if (Hash::check($enteredCode, $hashedCode)) {
                unset($remainingCodes[$index]);
                $matched = true;
                break;
            }
        }

        if (! $matched) {
            return back()
                ->withInput()
                ->withErrors([
                    'recovery_code' =>
                    'That recovery code is invalid or has already been used.',
                ]);
        }

        $user->recovery_codes = array_values($remainingCodes);
        $user->save();

        Auth::login($user);

        $request->session()->forget(
            'two_factor_pending_user_id'
        );

        $request->session()->regenerate();

        $request->session()->put(
            'two_factor_passed',
            true
        );

        return redirect()
            ->intended(route('home'))
            ->with(
                'status',
                'You signed in using a recovery code. '
                    . 'Remember to create new codes if needed.'
            );
    }
    
    public function setup()
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            return redirect()
                ->route('home')
                ->withErrors(['code' => 'Forbidden.']);
        }
        $google2fa = new Google2FA();

        if ($user->two_factor_confirmed_at) {
            return redirect()
                ->route('home')
                ->with('status', 'Two-factor authentication is already enabled.');
        }

        if (! $user->two_factor_secret) {
            $secret = $google2fa->generateSecretKey();

            if (! is_string($secret) || $secret === '') {
                return redirect()
                    ->route('home')
                    ->withErrors(['code' => 'Unable to start two-factor authentication. Please try again.']);
            }

            $user->setAttribute('two_factor_secret', $secret);
            $user->save();
        }

        $issuer = 'KIT214-514 Secure Login Program';
        $accountName = $user->username;

        $qrUrl = $google2fa->getQRCodeUrl(
            $issuer,
            $accountName,
            $user->two_factor_secret
        );

        $renderer = new ImageRenderer(
            new RendererStyle(220),
            new SvgImageBackEnd()
        );

        $writer = new Writer($renderer);
        $qrCode = $writer->writeString($qrUrl);

        return view('two-factor.setup', [
            'secret' => $user->two_factor_secret,
            'qrCode' => $qrCode,
        ]);
    }

    public function confirmSetup(Request $request)
    {
        $validated = $request->validate([
            'code' => [
                'required',
                'digits:6',
            ],
        ]);

        $user = Auth::user();


        if (! $user instanceof User) {
            return redirect()
                ->route('home')
                ->withErrors(['code' => 'Forbidden.']);
        }
        if (! $user->two_factor_secret) {
            return back()->withErrors([
                'code' => 'Two-factor setup has not been started.',
            ]);
        }

        $google2fa = new Google2FA();

        $valid = $google2fa->verifyKey(
            $user->two_factor_secret,
            $validated['code']
        );

        if (! $valid) {
            return back()
                ->withInput()
                ->withErrors([
                    'code' =>
                    'That code is incorrect or has expired. '
                        . 'Please try the current code again.',
                ]);
        }

        $recoveryCodes = [];

        for ($i = 0; $i < 8; $i++) {
            $recoveryCodes[] = strtoupper(
                bin2hex(random_bytes(8))
            );
        }

        $hashedRecoveryCodes = array_map(
            fn($code) => Hash::make($code),
            $recoveryCodes
        );

        $user->two_factor_confirmed_at = now();
        $user->recovery_codes = $hashedRecoveryCodes;
        $user->save();

        return view('two-factor.recovery-codes', [
            'recoveryCodes' => $recoveryCodes,
        ]);
    }

    public function skip()
    {
        return redirect()
            ->route('home')
            ->with(
                'status',
                'Two-factor authentication was skipped. '
                    . 'You can enable it later from the home page.'
            );
    }
}
