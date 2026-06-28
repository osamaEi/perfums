@php
    // Rose accent when browsing the Women section or viewing a women's product.
    $accent = ($accent ?? null)
        ?? (request('gender') === 'women' ? 'rose' : 'teal');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ in_array(app()->getLocale(), ['ar']) ? 'rtl' : 'ltr' }}" data-accent="{{ $accent }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>
    {{-- Set theme before paint to avoid flash --}}
    <script>
        (function(){
            try{
                var t = localStorage.getItem('pp-theme');
                if(!t){ t = matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'; }
                document.documentElement.setAttribute('data-theme', t);
            }catch(e){ document.documentElement.setAttribute('data-theme','light'); }
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/shop.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="{{ route('home') }}" class="brand">
                @if(file_exists(public_path('images/logo.png')))
                    <img src="{{ asset('images/logo.png') }}" alt="{{ config('app.name') }}" class="brand-logo">
                @else
                    <span class="brand-mark">✦</span>
                    <span class="brand-name">{{ config('app.name') }}</span>
                @endif
            </a>
            <nav class="main-nav">
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('shop.index') }}">Shop</a>
                <a href="{{ route('shop.index', ['gender' => 'women']) }}">Women</a>
                <a href="{{ route('shop.index', ['gender' => 'men']) }}">Men</a>
            </nav>
            <form action="{{ route('shop.index') }}" method="GET" class="search-box">
                <input type="search" name="q" placeholder="Search scents…" value="{{ request('q') }}">
                <button type="submit" aria-label="Search">⌕</button>
            </form>
            <button type="button" class="theme-toggle" id="themeToggle" aria-label="Toggle dark mode" title="Toggle dark mode">
                <span class="icon-light">🌙</span><span class="icon-dark">☀</span>
            </button>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container footer-grid">
            <div>
                <div class="brand">
                    @if(file_exists(public_path('images/logo.png')))
                        <img src="{{ asset('images/logo.png') }}" alt="{{ config('app.name') }}" class="brand-logo">
                    @else
                        <span class="brand-mark">✦</span><span class="brand-name">{{ config('app.name') }}</span>
                    @endif
                </div>
                <p class="muted">Create your own perfume — crafted from the world's finest oils.</p>
            </div>
            <div>
                <h4>Explore</h4>
                <a href="{{ route('shop.index') }}">All Perfumes</a>
                <a href="{{ route('shop.index', ['gender' => 'women']) }}">For Her</a>
                <a href="{{ route('shop.index', ['gender' => 'men']) }}">For Him</a>
            </div>
            <div>
                <h4>House</h4>
                <a href="{{ route('admin.login') }}">Admin</a>
                <span class="muted">© {{ date('Y') }} {{ config('app.name') }}</span>
            </div>
        </div>
    </footer>

    <script>
        document.getElementById('themeToggle').addEventListener('click', function(){
            var cur = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', cur);
            try{ localStorage.setItem('pp-theme', cur); }catch(e){}
        });
    </script>
</body>
</html>
