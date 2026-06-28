@extends('layouts.shop')
@section('title', config('app.name').' — Rare Fragrances')

@section('content')
<section class="hero">
    <div class="hero-inner">
        <p class="eyebrow">Create Your Own Perfume</p>
        <h1>Your scent.<br>Your <em>planet</em>.</h1>
        <p>A universe of rare, long-lasting perfumes — composed from the world's finest oils and absolutes.</p>
        <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap">
            <a href="{{ route('shop.index') }}" class="btn btn-gold">Discover the Collection</a>
            <a href="{{ route('shop.index', ['gender' => 'women']) }}" class="btn btn-ghost">For Her</a>
        </div>
    </div>
</section>

@if($categories->count())
<section class="section" style="padding-bottom:0">
    <div class="container cats">
        @foreach($categories as $cat)
            <a href="{{ route('shop.index', ['category' => $cat->slug]) }}" class="cat-chip">{{ $cat->name }} ({{ $cat->products_count }})</a>
        @endforeach
    </div>
</section>
@endif

@if($featured->count())
<section class="section">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">Signature Selection</p>
            <h2>Featured Perfumes</h2>
        </div>
        <div class="grid">
            @foreach($featured as $product)
                @include('shop.partials.card')
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="section" style="padding-top:0">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">Just Arrived</p>
            <h2>New This Season</h2>
        </div>
        @if($newest->count())
        <div class="grid">
            @foreach($newest as $product)
                @include('shop.partials.card')
            @endforeach
        </div>
        @else
        <p class="empty">No perfumes yet — add some from the admin dashboard.</p>
        @endif
        <div style="text-align:center;margin-top:46px">
            <a href="{{ route('shop.index') }}" class="btn btn-ghost">View All</a>
        </div>
    </div>
</section>
@endsection
