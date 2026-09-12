<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 – Access Denied</title>
    <link rel="stylesheet" href="{{ asset('css/error.css') }}">
</head>

<body>
    <div class="card">
        <span class="icon">🚫</span>
        <h1>Access Denied</h1>
        <p class="http-code">HTTP 403 Forbidden</p>
        <p>
            This page requires <strong>Two-Factor Authentication</strong>
            to be completed before you can access it.<br><br>
            You are logged in, but your identity has not been verified
            with your authenticator app for this session.
        </p>
        <div class="actions">
            <a href="{{ route('two-factor.setup') }}" class="btn btn-primary">
                🔐 Set Up Two Factor Authentication
            </a>
            <a href="{{ route('home') }}" class="btn btn-secondary">
                ← Go Home
            </a>
        </div>
    </div>
</body>

</html>