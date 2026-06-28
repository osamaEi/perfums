<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
<div class="admin">
    <aside class="sidebar">
        <div class="logo">
            @if(file_exists(public_path('images/logo.png')))
                <img src="{{ asset('images/logo.png') }}" alt="{{ config('app.name') }}">
            @else
                <span class="text">{{ config('app.name') }}</span>
            @endif
        </div>
        <nav class="nav">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><span class="ico">▦</span> Dashboard</a>
            <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}"><span class="ico">⚱</span> Products</a>
            <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"><span class="ico">❏</span> Categories</a>
            <a href="{{ route('home') }}" target="_blank"><span class="ico">↗</span> View Store</a>
        </nav>
        <div class="sidebar-foot">
            <div class="muted" style="font-size:13px;margin-bottom:10px">{{ auth()->user()->name }}</div>
            <form method="POST" action="{{ route('admin.logout') }}">@csrf
                <button class="btn btn-ghost btn-sm w-full justify-center">Sign out</button>
            </form>
        </div>
    </aside>

    <main class="main">
        @if(session('status'))
            <div class="alert alert-ok">{{ session('status') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-err">
                <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif
        @yield('content')
    </main>
</div>
@stack('scripts')
</body>
</html>
