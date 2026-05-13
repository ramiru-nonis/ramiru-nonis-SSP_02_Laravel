@extends('layouts.app')

@section('title', 'Add New Product')

@section('content')
<div style="background:#F3F4F6; min-height:100vh; padding:2rem 0;">
    <div style="max-width:800px; margin:0 auto; padding:0 2rem;">
        <div style="margin-bottom:2rem;">
            <a href="{{ route('admin.products') }}" style="color:#C9A84C; text-decoration:none; font-size:.875rem; font-weight:600; display:flex; align-items:center; gap:.5rem;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                Back to Inventory
            </a>
            <h1 style="font-family:'Cormorant Garamond', serif; font-size:2.5rem; margin:1rem 0 0 0; color:#0D0D0D;">Add New Product</h1>
        </div>

        <div style="background:white; border-radius:12px; border:1px solid #E5E7EB; box-shadow:0 4px 6px -1px rgba(0,0,0,.05); padding:2.5rem;">
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" style="display:flex; flex-direction:column; gap:1.5rem;">
                @csrf
                
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5rem;">
                    <div>
                        <label style="display:block; font-size:.75rem; font-weight:600; text-transform:uppercase; letter-spacing:.05em; color:#6B6B6B; margin-bottom:.5rem;">Brand</label>
                        <input type="text" name="brand" value="{{ old('brand') }}" required placeholder="e.g. Apple, Samsung"
                            style="width:100%; padding:.75rem 1rem; border:1px solid #D1D5DB; border-radius:6px; font-size:.95rem; outline:none; transition:border-color .2s;"
                            onfocus="this.style.borderColor='#C9A84C'">
                        @error('brand') <p style="color:#EF4444; font-size:.75rem; margin-top:.25rem;">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label style="display:block; font-size:.75rem; font-weight:600; text-transform:uppercase; letter-spacing:.05em; color:#6B6B6B; margin-bottom:.5rem;">Model Name</label>
                        <input type="text" name="model_name" value="{{ old('model_name') }}" required placeholder="e.g. iPhone 15 Pro"
                            style="width:100%; padding:.75rem 1rem; border:1px solid #D1D5DB; border-radius:6px; font-size:.95rem; outline:none; transition:border-color .2s;"
                            onfocus="this.style.borderColor='#C9A84C'">
                        @error('model_name') <p style="color:#EF4444; font-size:.75rem; margin-top:.25rem;">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:1.5rem;">
                    <div>
                        <label style="display:block; font-size:.75rem; font-weight:600; text-transform:uppercase; letter-spacing:.05em; color:#6B6B6B; margin-bottom:.5rem;">Category</label>
                        <select name="category" required style="width:100%; padding:.75rem 1rem; border:1px solid #D1D5DB; border-radius:6px; font-size:.95rem; outline:none; background:white;">
                            <option value="smartphone" {{ old('category') == 'smartphone' ? 'selected' : '' }}>Smartphone</option>
                            <option value="laptop" {{ old('category') == 'laptop' ? 'selected' : '' }}>Laptop</option>
                            <option value="audio" {{ old('category') == 'audio' ? 'selected' : '' }}>Audio</option>
                            <option value="accessory" {{ old('category') == 'accessory' ? 'selected' : '' }}>Accessory</option>
                        </select>
                        @error('category') <p style="color:#EF4444; font-size:.75rem; margin-top:.25rem;">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label style="display:block; font-size:.75rem; font-weight:600; text-transform:uppercase; letter-spacing:.05em; color:#6B6B6B; margin-bottom:.5rem;">Price ($)</label>
                        <input type="number" step="0.01" name="price" value="{{ old('price') }}" required placeholder="0.00"
                            style="width:100%; padding:.75rem 1rem; border:1px solid #D1D5DB; border-radius:6px; font-size:.95rem; outline:none; transition:border-color .2s;"
                            onfocus="this.style.borderColor='#C9A84C'">
                        @error('price') <p style="color:#EF4444; font-size:.75rem; margin-top:.25rem;">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label style="display:block; font-size:.75rem; font-weight:600; text-transform:uppercase; letter-spacing:.05em; color:#6B6B6B; margin-bottom:.5rem;">Stock Units</label>
                        <input type="number" name="stock" value="{{ old('stock') }}" required placeholder="0"
                            style="width:100%; padding:.75rem 1rem; border:1px solid #D1D5DB; border-radius:6px; font-size:.95rem; outline:none; transition:border-color .2s;"
                            onfocus="this.style.borderColor='#C9A84C'">
                        @error('stock') <p style="color:#EF4444; font-size:.75rem; margin-top:.25rem;">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label style="display:block; font-size:.75rem; font-weight:600; text-transform:uppercase; letter-spacing:.05em; color:#6B6B6B; margin-bottom:.5rem;">Description</label>
                    <textarea name="description" rows="4" required placeholder="Describe the luxury experience..."
                        style="width:100%; padding:.75rem 1rem; border:1px solid #D1D5DB; border-radius:6px; font-size:.95rem; outline:none; resize:none; transition:border-color .2s;"
                        onfocus="this.style.borderColor='#C9A84C'">{{ old('description') }}</textarea>
                    @error('description') <p style="color:#EF4444; font-size:.75rem; margin-top:.25rem;">{{ $message }}</p> @enderror
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5rem;">
                    <div>
                        <label style="display:block; font-size:.75rem; font-weight:600; text-transform:uppercase; letter-spacing:.05em; color:#6B6B6B; margin-bottom:.5rem;">Initial Status</label>
                        <div style="display:flex; gap:1rem; padding:.75rem 0;">
                            <label style="display:flex; align-items:center; gap:.5rem; font-size:.9rem; cursor:pointer;">
                                <input type="radio" name="status" value="active" {{ old('status', 'active') == 'active' ? 'checked' : '' }} style="accent-color:#C9A84C;"> Active
                            </label>
                            <label style="display:flex; align-items:center; gap:.5rem; font-size:.9rem; cursor:pointer;">
                                <input type="radio" name="status" value="inactive" {{ old('status') == 'inactive' ? 'checked' : '' }} style="accent-color:#C9A84C;"> Inactive
                            </label>
                        </div>
                    </div>
                    <div>
                        <label style="display:block; font-size:.75rem; font-weight:600; text-transform:uppercase; letter-spacing:.05em; color:#6B6B6B; margin-bottom:.5rem;">Product Image</label>
                        <input type="file" name="image" required accept="image/*"
                            style="width:100%; font-size:.875rem; color:#6B6B6B; padding:.4rem 0;">
                        <p style="font-size:.7rem; color:#9CA3AF; margin-top:.25rem;">JPEG, PNG, JPG or GIF (Max 2MB)</p>
                        @error('image') <p style="color:#EF4444; font-size:.75rem; margin-top:.25rem;">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div style="margin-top:1rem; border-top:1px solid #F3F4F6; padding-top:2rem;">
                    <button type="submit" style="width:100%; padding:1rem; background:#0D0D0D; color:white; border:none; border-radius:6px; font-size:.875rem; font-weight:600; text-transform:uppercase; letter-spacing:.1em; cursor:pointer; transition:all .2s;" onmouseover="this.style.background='#C9A84C'" onmouseout="this.style.background='#0D0D0D'">
                        Create Product
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
