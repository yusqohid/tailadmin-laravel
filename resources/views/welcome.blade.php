<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Template</title>
    <link href="{{ asset('tailadmin/style.css') }}" rel="stylesheet">
</head>

<body>
    <h1>Selamat datang di tailadmin</h1>
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <a href="{{ route('login') }}">Login</a>
    <a href="{{ route('signup') }}">Sign Up</a>
</body>

</html>
