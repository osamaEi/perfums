@extends('admin.layout')
@section('title', 'Categories')

@section('content')
<div class="topbar">
    <div><p class="crumb">Catalog</p><h1>Categories</h1></div>
</div>

<div style="display:grid;grid-template-columns:1fr 360px;gap:24px;align-items:start">
    <div class="panel mb-0">
        <table>
            <thead><tr><th>Name</th><th>Products</th><th></th></tr></thead>
            <tbody>
            @forelse($categories as $cat)
                <tr>
                    <td>
                        {{ $cat->name }}
                        @if($cat->name_ar)<div class="muted" style="font-size:12px" dir="rtl">{{ $cat->name_ar }}</div>@endif
                    </td>
                    <td class="muted">{{ $cat->products_count }}</td>
                    <td style="white-space:nowrap;text-align:end">
                        <button class="btn btn-ghost btn-sm" onclick="editCat({{ $cat->id }},'{{ addslashes($cat->name) }}','{{ addslashes($cat->name_ar) }}','{{ addslashes($cat->description) }}')">Edit</button>
                        <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" style="display:inline" onsubmit="return confirm('Delete this category?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="muted" style="text-align:center;padding:30px">No categories yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="panel mb-0">
        <div class="panel-head"><h3 id="formTitle">Add Category</h3></div>
        <div class="panel-body">
            <form method="POST" id="catForm" action="{{ route('admin.categories.store') }}">
                @csrf
                <input type="hidden" name="_method" id="catMethod" value="POST">
                <div style="margin-bottom:16px">
                    <label>Name *</label>
                    <input type="text" name="name" id="catName" required>
                </div>
                <div style="margin-bottom:16px">
                    <label>Arabic Name</label>
                    <input type="text" name="name_ar" id="catNameAr" dir="rtl">
                </div>
                <div style="margin-bottom:18px">
                    <label>Description</label>
                    <textarea name="description" id="catDesc"></textarea>
                </div>
                <div style="display:flex;gap:10px">
                    <button class="btn btn-gold w-full justify-center">Save</button>
                    <button type="button" class="btn btn-ghost" id="cancelEdit" style="display:none" onclick="resetCat()">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
const baseAction = "{{ url('admin/categories') }}";
function editCat(id, name, nameAr, desc){
    document.getElementById('formTitle').textContent = 'Edit Category';
    document.getElementById('catForm').action = baseAction + '/' + id;
    document.getElementById('catMethod').value = 'PUT';
    document.getElementById('catName').value = name;
    document.getElementById('catNameAr').value = nameAr;
    document.getElementById('catDesc').value = desc;
    document.getElementById('cancelEdit').style.display = 'inline-flex';
    window.scrollTo({top:0,behavior:'smooth'});
}
function resetCat(){
    document.getElementById('formTitle').textContent = 'Add Category';
    document.getElementById('catForm').action = baseAction;
    document.getElementById('catMethod').value = 'POST';
    document.getElementById('catForm').reset();
    document.getElementById('cancelEdit').style.display = 'none';
}
</script>
@endpush
@endsection
