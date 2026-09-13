@extends('layouts.app')

@section('title', 'Save Recovery Codes')

@section('content')
<div class="two-factor-card recovery-card">
    <h1>Save your recovery codes</h1>

    <div class="errors">
        <strong>Important:</strong>

        Save these codes somewhere safe. They are shown only once.
        Each code can be used one time.
    </div>

    <ul>
        @foreach($recoveryCodes as $code)
        <li>
            <code>{{ $code }}</code>
        </li>
        @endforeach
    </ul>

    <p class="muted">
        You can use one recovery code if you lose access
        to your authenticator app.
    </p>

    <a
        class="link"
        href="{{ route('home') }}">
        Continue to secure home
    </a>
</div>
@endsection