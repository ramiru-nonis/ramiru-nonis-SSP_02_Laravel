@extends('layouts.luxury')

@section('title', 'Your Acquisition History')

@section('content')
<main style="min-height:100vh; background:#FAFAF8; padding:5rem 2rem;">
    <div style="max-width:1100px; margin:0 auto;">
        <div style="margin-bottom:4rem;">
            <div style="font-size:.7rem; letter-spacing:.3em; color:#C9A84C; text-transform:uppercase; font-weight:600; margin-bottom:1rem;">Dashboard</div>
            <h1 style="font-family:'Cormorant Garamond', serif; font-size:3rem; font-weight:600; color:#0D0D0D;">Your Order History</h1>
            <p style="color:#6B6B6B; margin-top:0.5rem;">Review and manage your curated selection of luxury acquisitions.</p>
        </div>

        @if($orders->count() > 0)
            <div style="display:flex; flex-direction:column; gap:2rem;">
                @foreach($orders as $order)
                    <div style="background:white; border:1px solid #F0F0F0; border-radius:4px; overflow:hidden; box-shadow:0 4px 20px rgba(0,0,0,0.02);">
                        <!-- Order Header -->
                        <div style="background:#FBFBFB; padding:1.5rem 2.5rem; border-bottom:1px solid #F0F0F0; display:flex; justify-content:space-between; align-items:center;">
                            <div style="display:flex; gap:3rem;">
                                <div>
                                    <div style="font-size:0.6rem; text-transform:uppercase; letter-spacing:1px; color:#9CA3AF; margin-bottom:0.25rem;">Order Placed</div>
                                    <div style="font-size:0.85rem; font-weight:600; color:#1A1A1A;">{{ $order->created_at->format('F d, Y') }}</div>
                                </div>
                                <div>
                                    <div style="font-size:0.6rem; text-transform:uppercase; letter-spacing:1px; color:#9CA3AF; margin-bottom:0.25rem;">Total Amount</div>
                                    <div style="font-size:0.85rem; font-weight:600; color:#1A1A1A;">${{ number_format($order->price * $order->quantity, 2) }}</div>
                                </div>
                                <div>
                                    <div style="font-size:0.6rem; text-transform:uppercase; letter-spacing:1px; color:#9CA3AF; margin-bottom:0.25rem;">Status</div>
                                    <div style="display:flex; align-items:center; gap:0.4rem;">
                                        <span style="width:6px; height:6px; border-radius:50%; background:{{ $order->status === 'completed' ? '#10B981' : ($order->status === 'cancelled' ? '#EF4444' : '#C9A84C') }};"></span>
                                        <span style="font-size:0.75rem; font-weight:700; text-transform:uppercase; color:{{ $order->status === 'completed' ? '#10B981' : ($order->status === 'cancelled' ? '#EF4444' : '#C9A84C') }};">{{ $order->status }}</span>
                                    </div>
                                </div>
                            </div>
                            <div style="font-size:0.75rem; color:#9CA3AF;">#ORDER-{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</div>
                        </div>

                        <!-- Order Content -->
                        <div style="padding:2rem 2.5rem; display:flex; gap:2.5rem; align-items:center;">
                            <div style="width:120px; height:90px; background:#F8F8F8; border-radius:2px; overflow:hidden; flex-shrink:0;">
                                <img src="{{ $order->product->mainImage ? $order->product->mainImage->image_path : 'https://placehold.co/200' }}" style="width:100%; height:100%; object-fit:cover;">
                            </div>
                            <div style="flex:1;">
                                <div style="font-size:0.7rem; color:#C9A84C; text-transform:uppercase; letter-spacing:1px; font-weight:600; margin-bottom:0.25rem;">{{ $order->product->brand }}</div>
                                <h3 style="font-family:'Cormorant Garamond', serif; font-size:1.5rem; font-weight:600; color:#0D0D0D; margin:0;">{{ $order->product->model_name }}</h3>
                                <p style="font-size:0.85rem; color:#6B6B6B; margin-top:0.5rem;">Quantity: {{ $order->quantity }} · Unit Price: ${{ number_format($order->price, 2) }}</p>
                            </div>
                            <div>
                                <a href="{{ route('products.show', $order->productID) }}" style="display:inline-block; padding:0.75rem 1.5rem; border:1px solid #0D0D0D; color:#0D0D0D; font-size:0.7rem; font-weight:700; text-transform:uppercase; letter-spacing:1px; text-decoration:none; border-radius:2px; transition:all 0.3s;" onmouseover="this.style.borderColor='#C9A84C'; this.style.color='#C9A84C'" onmouseout="this.style.borderColor='#0D0D0D'; this.style.color='#0D0D0D'">View Product</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div style="text-align:center; padding:6rem 2rem; background:white; border:1px solid #F0F0F0; border-radius:4px;">
                <div style="font-size:4rem; margin-bottom:1.5rem;">📜</div>
                <h3 style="font-family:'Cormorant Garamond', serif; font-size:1.75rem; color:#0D0D0D; margin-bottom:0.5rem;">No Acquisitions Yet</h3>
                <p style="color:#6B6B6B; margin-bottom:2.5rem;">Start building your private collection of the world's finest electronics.</p>
                <a href="{{ route('products.index') }}" style="display:inline-block; padding:1rem 3rem; background:#C9A84C; color:#0D0D0D; font-size:0.8rem; font-weight:700; text-transform:uppercase; letter-spacing:1px; text-decoration:none; border-radius:2px;">Explore Collection</a>
            </div>
        @endif
    </div>
</main>
@endsection
