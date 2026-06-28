@extends('admin.layout')
@section('title', 'Edit '.$product->name)

@section('content')
<div class="topbar">
    <div><p class="crumb"><a href="{{ route('admin.products.index') }}">Products</a> / Edit</p><h1>{{ $product->name }}</h1></div>
    <a href="{{ route('shop.show', $product) }}" target="_blank" class="btn btn-ghost">View in store ↗</a>
</div>

<form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="panel"><div class="panel-body">
        @include('admin.products._form')
    </div></div>

    <div style="display:flex;gap:12px;margin-bottom:24px">
        <button type="submit" class="btn btn-gold">Save Changes</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-ghost">Back</a>
    </div>
</form>

<div class="panel">
    <div class="panel-head"><h3>Photos ({{ $product->images->count() }})</h3></div>
    <div class="panel-body">
        @if($product->images->count())
            <div class="img-grid" style="margin-bottom:22px">
                @foreach($product->images as $img)
                    <div class="img-cell">
                        @if($img->is_primary)<span class="star">★ Primary</span>@endif
                        <img src="{{ $img->url }}" alt="">
                        <div class="img-tools">
                            @unless($img->is_primary)
                            <form method="POST" action="{{ route('admin.images.primary', $img) }}">@csrf
                                <button class="iconbtn" title="Set as primary">★</button>
                            </form>
                            @endunless
                            <form method="POST" action="{{ route('admin.images.delete', $img) }}" onsubmit="return confirm('Delete this image?')">
                                @csrf @method('DELETE')
                                <button class="iconbtn" title="Delete">✕</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="muted" style="margin-bottom:18px">No photos yet.</p>
        @endif

        <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            {{-- resend required fields so validation passes when only adding images --}}
            <input type="hidden" name="name" value="{{ $product->name }}">
            <input type="hidden" name="gender" value="{{ $product->gender }}">
            <input type="hidden" name="price" value="{{ $product->price }}">
            <input type="hidden" name="stock" value="{{ $product->stock }}">
            <input type="hidden" name="is_active" value="{{ $product->is_active ? 1 : 0 }}">
            <input type="hidden" name="is_featured" value="{{ $product->is_featured ? 1 : 0 }}">
            <input type="hidden" name="category_id" value="{{ $product->category_id }}">
            <label class="dropzone" for="moreImages">
                <div style="font-size:26px">⬆</div>
                <div>Add more photos</div>
                <input type="file" id="moreImages" name="images[]" accept="image/*" multiple hidden
                       onchange="this.closest('form').submit()">
            </label>
        </form>
    </div>
</div>
@endsection
