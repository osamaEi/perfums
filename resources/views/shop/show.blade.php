@php($accent = $product->gender === 'women' ? 'rose' : 'teal')
@extends('layouts.shop', ['accent' => $accent])
@section('title', $product->name.' — '.config('app.name'))

@section('content')
<div class="container">
    <div class="pdp">
        <div>
            <div class="gallery-main">
                <img id="mainImage" src="{{ $product->thumbnail_url }}" alt="{{ $product->name }}">
            </div>
            @if($product->images->count() > 1)
            <div class="gallery-thumbs">
                @foreach($product->images as $img)
                    <img src="{{ $img->url }}" class="{{ $loop->first ? 'active' : '' }}"
                         onclick="document.getElementById('mainImage').src=this.src;
                                  document.querySelectorAll('.gallery-thumbs img').forEach(t=>t.classList.remove('active'));
                                  this.classList.add('active')" alt="">
                @endforeach
            </div>
            @endif
        </div>

        <div class="pdp-info">
            <p class="eyebrow">{{ $product->brand ?: config('app.name') }}@if($product->category) · {{ $product->category->name }}@endif</p>
            <h1>{{ $product->name }}</h1>

            <div class="pdp-price">
                <span class="price-now">${{ number_format($product->current_price, 2) }}</span>
                @if($product->on_sale)<span class="price-was">${{ number_format($product->price, 2) }}</span>@endif
            </div>

            @if($product->description)
                <p class="pdp-desc">{{ $product->description }}</p>
            @endif

            <div style="display:flex;gap:14px;margin:28px 0">
                @if($product->stock > 0)
                    <button class="btn btn-gold" type="button">Add to Bag</button>
                    <span class="stock-in" style="align-self:center">● In stock</span>
                @else
                    <button class="btn btn-ghost" type="button" disabled style="opacity:.5;cursor:not-allowed">Sold Out</button>
                @endif
            </div>

            <ul class="spec-list">
                @if($product->scent_family)<li><span>Scent Family</span><span>{{ $product->scent_family }}</span></li>@endif
                @if($product->size_ml)<li><span>Size</span><span>{{ $product->size_ml }} ml</span></li>@endif
                <li><span>Gender</span><span>{{ ucfirst($product->gender) }}</span></li>
                @if($product->brand)<li><span>Brand</span><span>{{ $product->brand }}</span></li>@endif
            </ul>
        </div>
    </div>

    @if($related->count())
    <section class="section" style="padding-top:20px">
        <div class="section-head"><h2>You May Also Like</h2></div>
        <div class="grid">
            @foreach($related as $product)
                @include('shop.partials.card')
            @endforeach
        </div>
    </section>
    @endif
</div>
@endsection
