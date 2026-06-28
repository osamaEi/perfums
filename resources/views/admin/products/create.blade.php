@extends('admin.layout')
@section('title', 'New Product')

@section('content')
<div class="topbar">
    <div><p class="crumb"><a href="{{ route('admin.products.index') }}">Products</a> / New</p><h1>New Product</h1></div>
</div>

<form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="panel"><div class="panel-body">
        @include('admin.products._form')
    </div></div>

    <div class="panel">
        <div class="panel-head"><h3>Photos</h3></div>
        <div class="panel-body">
            <label class="dropzone" for="images">
                <div style="font-size:30px;margin-bottom:8px">⬆</div>
                <div>Click to upload perfume photos</div>
                <div class="muted" style="font-size:12px;margin-top:6px">JPG, PNG or WEBP · up to 4MB each · the first becomes the primary image</div>
                <input type="file" id="images" name="images[]" accept="image/*" multiple hidden onchange="document.getElementById('fileList').textContent=this.files.length+' file(s) selected'">
            </label>
            <p id="fileList" class="muted mt-3" style="font-size:13px"></p>
        </div>
    </div>

    <div style="display:flex;gap:12px">
        <button type="submit" class="btn btn-gold">Create Product</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-ghost">Cancel</a>
    </div>
</form>
@endsection
