<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 – Access Denied</title>
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/error.css') }}">
</head>

<body>
    <div class="card">
        <span class="icon"><i class="fa-solid fa-ban"></i>
        </span>
        <h1>Access Denied</h1>
        <p class="http-code">HTTP 403 Forbidden</p>
        <p>
            This page requires <strong>Two-Factor Authentication</strong>
            to be completed before you can access it.<br><br>
        </p>
        <div class="actions">
            <a href="{{ route('two-factor.setup') }}" class="btn btn-primary">
                <i class="fa-solid fa-lock"></i> Set Up Two Factor Authentication
            </a>
            <a href="{{ route('home') }}" class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left"></i> Go Home
            </a>
        </div>
    </div>
</body>

</html>