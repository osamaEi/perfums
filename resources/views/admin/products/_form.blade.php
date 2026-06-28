@php($p = $product ?? null)
<div class="form-grid">
    <div class="full">
        <label>Name *</label>
        <input type="text" name="name" value="{{ old('name', $p->name ?? '') }}" required>
    </div>
    <div>
        <label>Arabic Name (اسم المنتج)</label>
        <input type="text" name="name_ar" value="{{ old('name_ar', $p->name_ar ?? '') }}" dir="rtl">
    </div>
    <div>
        <label>Brand</label>
        <input type="text" name="brand" value="{{ old('brand', $p->brand ?? '') }}">
    </div>
    <div>
        <label>Category</label>
        <select name="category_id">
            <option value="">— None —</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(old('category_id', $p->category_id ?? '') == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label>Scent Family</label>
        <input type="text" name="scent_family" value="{{ old('scent_family', $p->scent_family ?? '') }}" placeholder="Oriental, Floral, Woody…">
    </div>
    <div>
        <label>Gender *</label>
        <select name="gender" required>
            @foreach(['unisex' => 'Unisex', 'women' => 'Women', 'men' => 'Men'] as $val => $label)
                <option value="{{ $val }}" @selected(old('gender', $p->gender ?? 'unisex') === $val)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label>Size (ml)</label>
        <input type="number" name="size_ml" value="{{ old('size_ml', $p->size_ml ?? '') }}" min="1">
    </div>
    <div>
        <label>Price ($) *</label>
        <input type="number" step="0.01" name="price" value="{{ old('price', $p->price ?? '') }}" min="0" required>
    </div>
    <div>
        <label>Sale Price ($)</label>
        <input type="number" step="0.01" name="sale_price" value="{{ old('sale_price', $p->sale_price ?? '') }}" min="0">
    </div>
    <div>
        <label>Stock *</label>
        <input type="number" name="stock" value="{{ old('stock', $p->stock ?? 0) }}" min="0" required>
    </div>
    <div class="full">
        <label>Description</label>
        <textarea name="description">{{ old('description', $p->description ?? '') }}</textarea>
    </div>
    <div class="full">
        <label>Arabic Description (الوصف)</label>
        <textarea name="description_ar" dir="rtl">{{ old('description_ar', $p->description_ar ?? '') }}</textarea>
    </div>
    <div class="full" style="display:flex;gap:30px">
        <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $p->is_active ?? true))> Active (visible in store)</label>
        <label class="check"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $p->is_featured ?? false))> Featured on homepage</label>
    </div>
</div>
