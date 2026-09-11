@extends('layouts.app')

@section('title', 'Use Recovery Code')

@section('content')

<div class="card">

    <h1>Use a recovery code</h1>

    <p class="muted">
        Enter one unused recovery code saved during
        two-factor setup.
    </p>

    @error('recovery_code')
    <div class="errors">
        {{ $message }}
    </div>
    @enderror

    <form
        method="POST"
        action="{{ route('two-factor.recovery.verify') }}">
        @csrf

        <label for="recovery_code">
            Recovery code
        </label>

        <input
            id="recovery_code"
            type="text"
            name="recovery_code"
            autocomplete="off"
            required>

        <button type="submit">
            Use recovery code
        </button>
    </form>

    <p>
        <a
            class="link"
            href="{{ route('two-factor.challenge') }}">
            Return to authenticator code
        </a>
    </p>

</div>

@endsection