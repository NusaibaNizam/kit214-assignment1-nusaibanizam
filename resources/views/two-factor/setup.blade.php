@extends('layouts.app')

@section('title', 'Set Up Two-Factor Authentication')

@section('content')
<div class="two-factor-card">
    <h1>Secure your account</h1>

    <p class="muted">
        Use an authenticator app such as Google Authenticator
        or Microsoft Authenticator.
    </p>

    <ol>
        <li>Open your authenticator app.</li>
        <li>Add a new account.</li>
        <li>Scan the QR code below.</li>
        <li>Enter the current six-digit code.</li>
    </ol>

    <div style="background:white; padding:1rem; display:inline-block;">
        {!! $qrCode !!}
    </div>

    <p>
        If you cannot scan the QR code, enter this secret manually:
    </p>

    <p>
        <code>{{ $secret }}</code>
    </p>

    <form
        method="POST"
        action="{{ route('two-factor.setup.confirm') }}">
        @csrf

        <label for="code">
            Enter the six-digit authenticator code
        </label>

        <input
            id="code"
            type="text"
            name="code"
            inputmode="numeric"
            autocomplete="one-time-code"
            maxlength="6"
            pattern="[0-9]{6}"
            required>

        @error('code')
        <div class="errors">
            {{ $message }}
        </div>
        @enderror

        <button type="submit">
            Confirm two-factor authentication
        </button>
    </form>

    <form
        method="POST"
        action="{{ route('two-factor.setup.skip') }}">
        @csrf

        <button
            type="submit"
            style="background:#475569;">
            Skip for now
        </button>
    </form>
</div>
@endsection