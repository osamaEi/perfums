<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
<div class="login-wrap">
    <div class="login-card">
        <div class="logo">
            @if(file_exists(public_path('images/logo.png')))
                <img src="{{ asset('images/logo.png') }}" alt="{{ config('app.name') }}">
            @else
                <div class="text">{{ config('app.name') }}</div>
            @endif
        </div>
        <p class="sub">Dashboard access</p>

        @if($errors->any())
            <div class="alert alert-err"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        @endif

        <form method="POST" action="{{ route('admin.login.attempt') }}">
            @csrf
            <div style="margin-bottom:16px">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" autofocus required>
            </div>
            <div style="margin-bottom:16px">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <label class="check" style="margin-bottom:22px">
                <input type="checkbox" name="remember"> Remember me
            </label>
            <button type="submit" class="btn btn-gold w-full justify-center">Sign in</button>
        </form>
    </div>
</div>
</body>
</html>
