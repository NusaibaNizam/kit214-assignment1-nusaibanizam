@extends('layouts.app')
@section('title', 'Log in')
@section('content')

<div class="card">
  <h1>Log in</h1>

  @if($errors->any())
    
    <div class="errors">   
        <ul>
             
            @foreach ($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
            
        </ul>
    </div>
    
  @endif

  <form method="POST" action="{{ route('login') }}">
    @csrf
    <label>Email</label>
    <input type="email" name="email" value="{{ old('email') }}" required autofocus>

    <label>Password</label>
    <div class="input-group">
            <input type="password" id="pw-login" name="password" required>
            <button type="button" class="pw-toggle" data-target="pw-login">Show</button>
        </div>

    <label>
      <input type="checkbox" name="remember"> Remember me
    </label>

    <button type="submit">Log in</button>
  </form>

  <a class="link" href="{{route('register')}}">Create an account</a>
</div>

@endsection