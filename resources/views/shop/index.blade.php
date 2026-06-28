@extends('layouts.shop')
@section('title', 'Shop — '.config('app.name'))

@section('content')
<div class="container">
    <div class="shop-head">
        <p class="eyebrow">The Collection</p>
        <h1>{{ request('q') ? 'Results for “'.request('q').'”' : 'All Perfumes' }}</h1>
    </div>

    <form method="GET" class="toolbar">
        @if(request('q'))<input type="hidden" name="q" value="{{ request('q') }}">@endif
        <select name="category" onchange="this.form.submit()">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->slug }}" @selected(request('category') === $cat->slug)>{{ $cat->name }}</option>
            @endforeach
        </select>
        <select name="gender" onchange="this.form.submit()">
            <option value="">All Genders</option>
            @foreach(['women' => 'Women', 'men' => 'Men', 'unisex' => 'Unisex'] as $val => $label)
                <option value="{{ $val }}" @selected(request('gender') === $val)>{{ $label }}</option>
            @endforeach
        </select>
        <select name="sort" onchange="this.form.submit()">
            <option value="">Newest</option>
            <option value="price_asc" @selected(request('sort')==='price_asc')>Price: Low to High</option>
            <option value="price_desc" @selected(request('sort')==='price_desc')>Price: High to Low</option>
            <option value="name" @selected(request('sort')==='name')>Name A–Z</option>
        </select>
    </form>

    @if($products->count())
        <div class="grid">
            @foreach($products as $product)
                @include('shop.partials.card')
            @endforeach
        </div>
        <div style="margin-top:40px">{{ $products->links() }}</div>
    @else
        <p class="empty">No perfumes match your filters.</p>
    @endif
</div>
@endsection
