@extends('layouts.app')
@section('title', 'Register')
@section('content')

<div class="card">
    <h1>Create your account</h1>

    @if($errors->any())
    
    <div class="errors">
        <ul>
            
            @foreach($errors->all() as $e)
            <li>{{ $e }}</li>
            @endforeach
            
        </ul>
    </div>
    
    @endif
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <label>Username</label>
        <input type="text" name="name" value="{{ old('name') }}" required>

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>

        <label>Password (min 12, mixed case + number + symbol)</label>
        <div class="input-group">
            <input type="password" id="pw-register" name="password" required>
            <button type="button" class="pw-toggle" data-target="pw-register">Show</button>
        </div>

        <label>Confirm password</label>
        <div class="input-group">
            <input type="password" id="pw2" name="password_confirmation" required>
            <button type="button" class="pw-toggle" data-target="pw2">Show</button>
        </div>

        <hr>

        <label>Full name <small class="hint">(encrypted)</small></label>
        <input type="text" name="full_name" value="{{ old('full_name') }}" required>

        <label>Phone <small class="hint">(encrypted)</small></label>
        <input type="text" name="phone" value="{{ old('phone') }}" required>

        <label>Location <small class="hint">(encrypted)</small></label>
        <input type="text" name="location" value="{{ old('location') }}" required>

        <button type="submit">Register</button>
    </form>

    <a class="link" href="{{ route('login') }}">Already have an account? Log in</a>
</div>

@endsection