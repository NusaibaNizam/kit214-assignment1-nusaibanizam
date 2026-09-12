@extends('layouts.app')
@section('title', 'Home')
@section('content')

<div class="card">
  <h1>Welcome, {{ auth()->user()->name }}</h1>

  <p>
    This is your secure home page. The fields below are stored
    <strong>RSA-encrypted</strong> in the database and decrypted
    transparently only for you.
  </p>

  <hr>

  <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
  <p><strong>Full name:</strong> {{ auth()->user()->full_name }}</p>
  <p><strong>Phone:</strong> {{ auth()->user()->phone }}</p>
  <p><strong>Location:</strong> {{ auth()->user()->location }}</p>

  <hr>

  @if(session('two_factor_passed'))
  <p>
    <a class="link" href="{{ route('nasa.index') }}">
      Explore the NASA Cosmic Time Machine
    </a>
  </p>
  @endif

  @if(auth()->user()->two_factor_confirmed_at)
  <p class="muted">
    Two-factor authentication is enabled.
  </p>
  @else
  <p>
    <a class="link" href="{{ route('two-factor.setup') }}">
      Set up authenticator-app security
    </a>
  </p>
  @endif
</div>

@endsection