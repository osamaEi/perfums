@php($p = $product)
<a href="{{ route('shop.show', $p) }}" class="card">
    <div class="card-media">
        @if($p->is_featured)<span class="badge">Featured</span>@endif
        @if($p->on_sale)<span class="badge sale">Sale</span>@endif
        <img src="{{ $p->thumbnail_url }}" alt="{{ $p->name }}" loading="lazy">
    </div>
    <div class="card-body">
        <span class="card-brand">{{ $p->brand ?: config('app.name') }}</span>
        <span class="card-name">{{ $p->name }}</span>
        <span class="card-meta">{{ $p->scent_family }}@if($p->size_ml) · {{ $p->size_ml }}ml @endif</span>
        <div class="card-price">
            <span class="price-now">${{ number_format($p->current_price, 2) }}</span>
            @if($p->on_sale)<span class="price-was">${{ number_format($p->price, 2) }}</span>@endif
        </div>
    </div>
</a>
