<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <title>@yield('title', 'Home') · KIT514 Secure</title>


</head>

<body>
    <header>
        <strong>KIT514 Secure</strong>
        <nav class="nav-actions">
            @auth
            <span class="greeting">Hi, {{ auth()->user()->name }}</span>

            @unless(request()->routeIs('home'))
            <a href="{{ route('home') }}">Home</a>
            @endunless

            @unless(request()->routeIs('access-log'))
            <a href="{{ route('access-log') }}">Access Logs</a>
            @endunless

            @if(session('two_factor_passed') && !request()->routeIs('nasa.index'))
            <a href="{{ route('nasa.index') }}">Cosmic Time-Machine API</a>
            @endif

            <form method="POST" action="{{ route('logout') }}" class="inline-form">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
            @else
            @unless(request()->routeIs('login'))
            <a href="{{ route('login') }}">Login</a>
            @endunless

            @unless(request()->routeIs('register'))
            <a href="{{ route('register') }}">Register</a>
            @endunless
            @endauth
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <script src="{{ asset('js/app.js') }}" defer></script>
</body>

</html>