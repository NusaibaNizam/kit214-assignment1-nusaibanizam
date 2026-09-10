<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <title>@yield('title', 'Home') · KIT514 Secure</title>


</head>

<body>
    <header>
        <strong>KIT514 Secure</strong>
        <nav class="nav-actions">
            @auth
            <span>Hi, {{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
            <a href="{{ route('access-log') }}">
                Access-logs
            </a>
            <a href="{{ route('nasa.index') }}">
                Cosmic Time-Machine
            </a>
            @else
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Register</a>
            @endauth
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <script src="{{ asset('js/app.js') }}" defer></script>
</body>

</html>