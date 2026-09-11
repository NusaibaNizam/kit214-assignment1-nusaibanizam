@extends('layouts.app')

@section('title', 'Authenticator Verification')

@section('content')
<div class="card">
    <h1>Verify your identity</h1>

    <p class="muted">
        Enter the six-digit code from your authenticator app
        to continue.
    </p>

    @error('code')
    <div class="errors">
        {{ $message }}
    </div>
    @enderror

    <form
        method="POST"
        action="{{ route('two-factor.challenge.verify') }}">
        @csrf

        <label for="code">
            Authenticator code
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

        <button type="submit">
            Verify and continue
        </button>
    </form>

    <p>
        <a
            class="link"
            href="{{ route('two-factor.recovery') }}">
            Use a recovery code instead
        </a>
    </p>
</div>
@endsection