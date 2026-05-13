@extends('layouts.app')

@section('title', 'Product Management')

@section('content')
<style>
    .stock-low { color: #EF4444 !important; }
    .stock-normal { color: #374151 !important; }
    .status-active { background: #ECFDF5 !important; color: #059669 !important; }
    .status-inactive { background: #F3F4F6 !important; color: #6B6B6B !important; }
</style>
<div style="background:#F3F4F6; min-height:100vh; padding:2rem 0;">
    <div style="max-width:1400px; margin:0 auto; padding:0 2rem;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2.5rem;">
            <div>
                <h1 style="font-family:'Cormorant Garamond', serif; font-size:2.5rem; margin:0; color:#0D0D0D;">Inventory Management</h1>
                <p style="color:#6B6B6B; font-size:.9rem; margin-top:.5rem;">Manage your luxury electronics catalog.</p>
            </div>
            <a href="{{ route('admin.products.create') }}" style="padding:.7rem 1.5rem; background:#C9A84C; border:none; color:white; border-radius:4px; font-size:.8rem; font-weight:600; text-transform:uppercase; letter-spacing:.05em; text-decoration:none; box-shadow:0 4px 6px -1px rgba(201,168,76,.2);">Add New Product</a>
        </div>

        @if(session('success'))
            <div style="background:#DEF7EC; color:#03543F; padding:1rem; border-radius:6px; margin-bottom:1.5rem; font-size:.9rem; border:1px solid #BCF0DA;">
                {{ session('success') }}
            </div>
        @endif

        <div style="background:white; border-radius:8px; border:1px solid #E5E7EB; box-shadow:0 1px 3px rgba(0,0,0,.05); overflow:hidden;">
            <div style="overflow-x:auto;">
                <table style="width:100%; border-collapse:collapse; text-align:left;">
                    <thead>
                        <tr style="background:#F9FAFB; border-bottom:1px solid #E5E7EB;">
                            <th style="padding:1rem 1.5rem; font-size:.75rem; color:#6B6B6B; text-transform:uppercase; letter-spacing:.05em;">Product</th>
                            <th style="padding:1rem 1.5rem; font-size:.75rem; color:#6B6B6B; text-transform:uppercase; letter-spacing:.05em;">Category</th>
                            <th style="padding:1rem 1.5rem; font-size:.75rem; color:#6B6B6B; text-transform:uppercase; letter-spacing:.05em;">Price</th>
                            <th style="padding:1rem 1.5rem; font-size:.75rem; color:#6B6B6B; text-transform:uppercase; letter-spacing:.05em;">Stock</th>
                            <th style="padding:1rem 1.5rem; font-size:.75rem; color:#6B6B6B; text-transform:uppercase; letter-spacing:.05em;">Status</th>
                            <th style="padding:1rem 1.5rem; font-size:.75rem; color:#6B6B6B; text-transform:uppercase; letter-spacing:.05em; text-align:right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                        <tr style="border-bottom:1px solid #F3F4F6;">
                            <td style="padding:1.25rem 1.5rem;">
                                <div style="display:flex; align-items:center; gap:1rem;">
                                    <div style="width:40px; height:40px; background:#F9FAFB; border-radius:4px; display:flex; align-items:center; justify-content:center; flex-shrink:0; border:1px solid #F3F4F6;">
                                        <img src="{{ $product->mainImage->image_path ?? '' }}" alt="" style="max-width:100%; max-height:100%; object-fit:contain;">
                                    </div>
                                    <div>
                                        <div style="font-size:.875rem; font-weight:600; color:#1A1A1A;">{{ $product->model_name }}</div>
                                        <div style="font-size:.75rem; color:#6B6B6B;">{{ $product->brand }}</div>
                                    </div>
                                </div>
                            </td>
                            <td style="padding:1.25rem 1.5rem; font-size:.875rem; color:#374151; text-transform:capitalize;">{{ $product->category }}</td>
                            <td style="padding:1.25rem 1.5rem; font-size:.875rem; color:#1A1A1A; font-weight:600;">${{ number_format($product->price, 2) }}</td>
                            <td style="padding:1.25rem 1.5rem;">
                                <div class="{{ $product->stock < 10 ? 'stock-low' : 'stock-normal' }}" style="font-size:.875rem; font-weight:500;">
                                    {{ $product->stock }} units
                                </div>
                            </td>
                            <td style="padding:1.25rem 1.5rem;">
                                <span class="{{ $product->status === 'active' ? 'status-active' : 'status-inactive' }}" style="padding:.25rem .75rem; border-radius:9999px; font-size:.75rem; font-weight:600; text-transform:capitalize;">
                                    {{ $product->status }}
                                </span>
                            </td>
                            <td style="padding:1.25rem 1.5rem; text-align:right;">
                                <div style="display:flex; justify-content:flex-end; gap:.75rem;">
                                    <a href="{{ route('admin.products.edit', $product->id) }}" style="color:#3B82F6; text-decoration:none; font-size:.875rem; font-weight:500;">Edit</a>
                                    <form action="{{ route('admin.products.delete', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="background:none; border:none; color:#EF4444; cursor:pointer; font-size:.875rem; font-weight:500; padding:0;">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" style="padding:3rem 1.5rem; text-align:center; color:#9CA3AF; font-size:.9rem;">No products found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
