@extends('admin.layout')
@section('title', 'Dashboard')

@section('content')
<div class="topbar">
    <div>
        <p class="crumb">Overview</p>
        <h1>Dashboard</h1>
    </div>
    <a href="{{ route('admin.products.create') }}" class="btn btn-gold">+ New Product</a>
</div>

<div class="stats">
    <div class="stat"><div class="label">Total Products</div><div class="value">{{ $stats['products'] }}</div></div>
    <div class="stat"><div class="label">Active</div><div class="value">{{ $stats['active'] }}</div></div>
    <div class="stat"><div class="label">Categories</div><div class="value">{{ $stats['categories'] }}</div></div>
    <div class="stat"><div class="label">Inventory Value</div><div class="value gold">${{ number_format($stats['inventory_value'], 0) }}</div></div>
</div>

<div class="panel">
    <div class="panel-head"><h3>Recently Added</h3><a href="{{ route('admin.products.index') }}" class="muted" style="font-size:13px">View all →</a></div>
    <table>
        <thead><tr><th></th><th>Name</th><th>Price</th><th>Stock</th><th>Status</th></tr></thead>
        <tbody>
        @forelse($recent as $p)
            <tr>
                <td><img src="{{ $p->thumbnail_url }}" class="row-thumb" alt=""></td>
                <td><a href="{{ route('admin.products.edit', $p) }}">{{ $p->name }}</a></td>
                <td>${{ number_format($p->current_price, 2) }}</td>
                <td>{{ $p->stock }}</td>
                <td>@if($p->is_active)<span class="pill on">Active</span>@else<span class="pill off">Hidden</span>@endif</td>
            </tr>
        @empty
            <tr><td colspan="5" class="muted" style="text-align:center;padding:30px">No products yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

@if($lowStock->count())
<div class="panel">
    <div class="panel-head"><h3>Low / Out of Stock</h3></div>
    <table>
        <thead><tr><th>Name</th><th>Stock</th></tr></thead>
        <tbody>
        @foreach($lowStock as $p)
            <tr>
                <td><a href="{{ route('admin.products.edit', $p) }}">{{ $p->name }}</a></td>
                <td>@if($p->stock == 0)<span class="pill off">Out of stock</span>@else <span class="pill feat">{{ $p->stock }} left</span>@endif</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endif
@endsection
