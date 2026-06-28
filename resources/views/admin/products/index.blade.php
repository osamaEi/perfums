@extends('admin.layout')
@section('title', 'Products')

@section('content')
<div class="topbar">
    <div><p class="crumb">Catalog</p><h1>Products</h1></div>
    <a href="{{ route('admin.products.create') }}" class="btn btn-gold">+ New Product</a>
</div>

<div class="panel">
    <div class="panel-head">
        <form method="GET" style="display:flex;gap:10px;width:100%;max-width:340px">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search products…">
            <button class="btn btn-ghost btn-sm">Search</button>
        </form>
    </div>
    <table>
        <thead><tr><th></th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse($products as $p)
            <tr>
                <td><img src="{{ $p->thumbnail_url }}" class="row-thumb" alt=""></td>
                <td>
                    <a href="{{ route('admin.products.edit', $p) }}">{{ $p->name }}</a>
                    <div class="muted" style="font-size:12px">{{ $p->brand }}</div>
                </td>
                <td class="muted">{{ $p->category?->name ?? '—' }}</td>
                <td>
                    ${{ number_format($p->current_price, 2) }}
                    @if($p->on_sale)<div class="muted" style="font-size:12px;text-decoration:line-through">${{ number_format($p->price, 2) }}</div>@endif
                </td>
                <td>{{ $p->stock }}</td>
                <td>
                    @if($p->is_active)<span class="pill on">Active</span>@else<span class="pill off">Hidden</span>@endif
                    @if($p->is_featured)<span class="pill feat">Featured</span>@endif
                </td>
                <td style="white-space:nowrap">
                    <a href="{{ route('admin.products.edit', $p) }}" class="btn btn-ghost btn-sm">Edit</a>
                    <form method="POST" action="{{ route('admin.products.destroy', $p) }}" style="display:inline"
                          onsubmit="return confirm('Delete this product and its images?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="muted" style="text-align:center;padding:36px">No products found. <a href="{{ route('admin.products.create') }}" style="color:var(--gold-soft)">Add your first perfume →</a></td></tr>
        @endforelse
        </tbody>
    </table>
</div>

{{ $products->links() }}
@endsection
