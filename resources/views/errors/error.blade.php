<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $exception->getStatusCode() }} | Error</title>

    <style>
        html,
        body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
        }

        body {
            background: #181e2a;
            color: #9aa6bb;
            font-family: Arial, Helvetica, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .error {
            text-align: center;
        }

        .error-code {
            font-size: 22px;
            letter-spacing: 1px;
        }
    </style>
</head>

<body>

    @php
    $code = $exception->getStatusCode();

    $messages = [
    400 => 'BAD REQUEST',
    401 => 'UNAUTHORIZED',
    404 => 'NOT FOUND',
    405 => 'METHOD NOT ALLOWED',
    419 => 'PAGE EXPIRED',
    429 => 'TOO MANY REQUESTS',
    500 => 'SERVER ERROR',
    503 => 'SERVICE UNAVAILABLE',
    ];

    $message = $messages[$code] ?? 'ERROR';
    @endphp

    <div class="error">
        <div class="error-code">
            {{ $code }} | {{ $message }}
        </div>
    </div>

</body>

</html>