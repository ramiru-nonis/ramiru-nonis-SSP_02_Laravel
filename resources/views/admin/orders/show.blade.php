@extends('layouts.app')

@section('title', 'Order Details')

@section('content')
<div style="background:#F3F4F6; min-height:100vh; padding:2rem 0;">
    <div style="max-width:900px; margin:0 auto; padding:0 2rem;">
        <div style="margin-bottom:2rem;">
            <a href="{{ route('admin.orders') }}" style="color:#C9A84C; text-decoration:none; font-size:.875rem; font-weight:600; display:flex; align-items:center; gap:.5rem;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                Back to Orders
            </a>
            <h1 style="font-family:'Cormorant Garamond', serif; font-size:2.5rem; margin:1rem 0 0 0; color:#0D0D0D;">Order #ORD-{{ $order->id }}</h1>
        </div>

        <div style="display:grid; grid-template-columns:2fr 1fr; gap:1.5rem;">
            <!-- Order Info -->
            <div style="display:flex; flex-direction:column; gap:1.5rem;">
                <div style="background:white; border-radius:12px; border:1px solid #E5E7EB; padding:2rem; box-shadow:0 1px 3px rgba(0,0,0,.05);">
                    <h2 style="font-size:1.1rem; margin:0 0 1.5rem 0; color:#0D0D0D; padding-bottom:1rem; border-bottom:1px solid #F3F4F6;">Product Information</h2>
                    <div style="display:flex; gap:1.5rem;">
                        <div style="width:100px; height:100px; background:#F9FAFB; border-radius:8px; border:1px solid #E5E7EB; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                            <img src="{{ $order->product->mainImage->image_path ?? '' }}" alt="" style="max-width:100%; max-height:100%; object-fit:contain;">
                        </div>
                        <div style="flex:1;">
                            <h3 style="font-size:1.25rem; margin:0; color:#1A1A1A;">{{ $order->product->model_name }}</h3>
                            <p style="color:#6B6B6B; font-size:.875rem; margin:.25rem 0 0 0;">{{ $order->product->brand }} | {{ ucfirst($order->product->category) }}</p>
                            <div style="margin-top:1.5rem; display:flex; justify-content:space-between; align-items:center;">
                                <div style="font-size:.875rem; color:#6B6B6B;">Quantity: <span style="color:#1A1A1A; font-weight:600;">{{ $order->quantity }}</span></div>
                                <div style="font-size:1.25rem; color:#0D0D0D; font-weight:700;">${{ number_format($order->price * $order->quantity, 2) }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div style="background:white; border-radius:12px; border:1px solid #E5E7EB; padding:2rem; box-shadow:0 1px 3px rgba(0,0,0,.05);">
                    <h2 style="font-size:1.1rem; margin:0 0 1.5rem 0; color:#0D0D0D; padding-bottom:1rem; border-bottom:1px solid #F3F4F6;">Customer Details</h2>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:2rem;">
                        <div>
                            <span style="display:block; font-size:.7rem; font-weight:700; text-transform:uppercase; letter-spacing:.1em; color:#9CA3AF; margin-bottom:.5rem;">Contact Information</span>
                            <div style="font-size:.9rem; color:#1A1A1A; font-weight:600;">{{ $order->customer->firstName }} {{ $order->customer->lastName }}</div>
                            <div style="font-size:.875rem; color:#6B6B6B; margin-top:.25rem;">{{ $order->customer->email }}</div>
                        </div>
                        <div>
                            <span style="display:block; font-size:.7rem; font-weight:700; text-transform:uppercase; letter-spacing:.1em; color:#9CA3AF; margin-bottom:.5rem;">Order Date</span>
                            <div style="font-size:.9rem; color:#1A1A1A; font-weight:600;">{{ $order->created_at->format('F d, Y') }}</div>
                            <div style="font-size:.875rem; color:#6B6B6B; margin-top:.25rem;">{{ $order->created_at->format('h:i A') }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status & Actions -->
            <div style="display:flex; flex-direction:column; gap:1.5rem;">
                <div style="background:white; border-radius:12px; border:1px solid #E5E7EB; padding:2rem; box-shadow:0 1px 3px rgba(0,0,0,.05);">
                    <h2 style="font-size:1.1rem; margin:0 0 1.5rem 0; color:#0D0D0D;">Update Status</h2>
                    <form action="{{ route('admin.orders.status', $order->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div style="display:flex; flex-direction:column; gap:1rem;">
                            <select name="status" style="width:100%; padding:.75rem; border:1px solid #D1D5DB; border-radius:6px; font-size:.9rem; outline:none; background:white;">
                                <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                            <button type="submit" style="width:100%; padding:.75rem; background:#0D0D0D; color:white; border:none; border-radius:6px; font-size:.8rem; font-weight:600; text-transform:uppercase; letter-spacing:.05em; cursor:pointer; transition:all .2s;" onmouseover="this.style.background='#C9A84C'" onmouseout="this.style.background='#0D0D0D'">
                                Update Status
                            </button>
                        </div>
                    </form>
                </div>

                <div style="background:#F9FAFB; border-radius:12px; border:1px dashed #D1D5DB; padding:1.5rem; text-align:center;">
                    <p style="font-size:.75rem; color:#6B6B6B; margin:0;">Shipping address and tracking info will be available once the order is marked as <strong>Completed</strong>.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
