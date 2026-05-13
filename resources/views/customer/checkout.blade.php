@extends('layouts.luxury')

@section('title', 'Exclusive Checkout')

@section('content')
<main style="min-height:100vh; background:#FAFAF8; padding:5rem 2rem;">
    <div style="max-width:1100px; margin:0 auto;">
        <div style="text-align:center; margin-bottom:4rem;">
            <div style="font-size:.7rem; letter-spacing:.3em; color:#C9A84C; text-transform:uppercase; font-weight:600; margin-bottom:1rem;">Secure Payment</div>
            <h1 style="font-family:'Cormorant Garamond', serif; font-size:3rem; font-weight:600; color:#0D0D0D;">Finalize Your Acquisition</h1>
        </div>

        <div style="display:grid; grid-template-columns: 1.5fr 1fr; gap:4rem; align-items:start;">
            <!-- Checkout Form -->
            <div style="background:white; border:1px solid #F0F0F0; border-radius:4px; padding:3rem; box-shadow:0 20px 40px rgba(0,0,0,0.03);">
                <form action="{{ route('checkout.process') }}" method="POST">
                    @csrf
                    <h3 style="font-family:'Cormorant Garamond', serif; font-size:1.5rem; color:#0D0D0D; margin-bottom:2rem; border-bottom:1px solid #F0F0F0; padding-bottom:1rem;">Delivery Particulars</h3>
                    
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5rem; margin-bottom:2rem;">
                        <div style="display:flex; flex-direction:column; gap:0.5rem;">
                            <label style="font-size:0.65rem; text-transform:uppercase; letter-spacing:1px; color:#9CA3AF; font-weight:700;">First Name</label>
                            <input type="text" value="{{ Auth::user()->firstName }}" readonly style="padding:0.875rem; border:1px solid #E5E7EB; border-radius:2px; background:#F9FAFB; color:#6B7280;">
                        </div>
                        <div style="display:flex; flex-direction:column; gap:0.5rem;">
                            <label style="font-size:0.65rem; text-transform:uppercase; letter-spacing:1px; color:#9CA3AF; font-weight:700;">Last Name</label>
                            <input type="text" value="{{ Auth::user()->lastName }}" readonly style="padding:0.875rem; border:1px solid #E5E7EB; border-radius:2px; background:#F9FAFB; color:#6B7280;">
                        </div>
                    </div>

                    <div style="display:flex; flex-direction:column; gap:0.5rem; margin-bottom:2rem;">
                        <label style="font-size:0.65rem; text-transform:uppercase; letter-spacing:1px; color:#9CA3AF; font-weight:700;">Shipping Address</label>
                        <input type="text" required placeholder="Street Address, Apartment, Suite" style="padding:0.875rem; border:1px solid #E5E7EB; border-radius:2px; outline:none;" onfocus="this.style.borderColor='#C9A84C'">
                    </div>

                    <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:1.5rem; margin-bottom:3rem;">
                        <div style="display:flex; flex-direction:column; gap:0.5rem;">
                            <label style="font-size:0.65rem; text-transform:uppercase; letter-spacing:1px; color:#9CA3AF; font-weight:700;">City</label>
                            <input type="text" required style="padding:0.875rem; border:1px solid #E5E7EB; border-radius:2px;">
                        </div>
                        <div style="display:flex; flex-direction:column; gap:0.5rem;">
                            <label style="font-size:0.65rem; text-transform:uppercase; letter-spacing:1px; color:#9CA3AF; font-weight:700;">Country</label>
                            <input type="text" required style="padding:0.875rem; border:1px solid #E5E7EB; border-radius:2px;">
                        </div>
                        <div style="display:flex; flex-direction:column; gap:0.5rem;">
                            <label style="font-size:0.65rem; text-transform:uppercase; letter-spacing:1px; color:#9CA3AF; font-weight:700;">Postal Code</label>
                            <input type="text" required style="padding:0.875rem; border:1px solid #E5E7EB; border-radius:2px;">
                        </div>
                    </div>

                    <h3 style="font-family:'Cormorant Garamond', serif; font-size:1.5rem; color:#0D0D0D; margin-bottom:2rem; border-bottom:1px solid #F0F0F0; padding-bottom:1rem;">Payment Method</h3>
                    <div style="padding:1.5rem; border:1px solid #C9A84C; background:#FFFDF9; border-radius:4px; margin-bottom:3rem; display:flex; align-items:center; gap:1rem;">
                        <span style="font-size:1.5rem;">💳</span>
                        <div>
                            <div style="font-size:0.85rem; font-weight:600; color:#0D0D0D;">Secure Luxury Wire / Card</div>
                            <div style="font-size:0.75rem; color:#6B6B6B;">Payments are processed through our encrypted private gateway.</div>
                        </div>
                    </div>

                    <button type="submit" style="width:100%; padding:1.25rem; background:#0D0D0D; color:#C9A84C; border:none; border-radius:2px; font-size:0.85rem; font-weight:700; text-transform:uppercase; letter-spacing:2px; cursor:pointer; transition:all 0.3s;" onmouseover="this.style.background='#C9A84C'; this.style.color='#0D0D0D'" onmouseout="this.style.background='#0D0D0D'; this.style.color='#C9A84C'">
                        Complete Purchase
                    </button>
                </form>
            </div>

            <!-- Summary -->
            <div style="background:white; border:1px solid #F0F0F0; border-radius:4px; padding:2.5rem; position:sticky; top:100px;">
                <h3 style="font-family:'Cormorant Garamond', serif; font-size:1.35rem; color:#0D0D0D; margin-bottom:2rem;">Acquisition Summary</h3>
                <div style="display:flex; flex-direction:column; gap:1.5rem; margin-bottom:2rem;">
                    @foreach($items as $item)
                        <div style="display:flex; gap:1rem; align-items:center;">
                            <div style="width:60px; height:60px; border-radius:2px; overflow:hidden; background:#F8F8F8; flex-shrink:0;">
                                <img src="{{ $item->product->mainImage ? $item->product->mainImage->image_path : 'https://placehold.co/100' }}" style="width:100%; height:100%; object-fit:cover;">
                            </div>
                            <div style="flex:1;">
                                <div style="font-size:0.85rem; font-weight:600; color:#0D0D0D;">{{ $item->product->model_name }}</div>
                                <div style="font-size:0.75rem; color:#9CA3AF;">Qty: {{ $item->quantity }}</div>
                            </div>
                            <div style="font-family:'Cormorant Garamond', serif; font-weight:700; color:#C9A84C;">
                                ${{ number_format($item->product->price * $item->quantity, 2) }}
                            </div>
                        </div>
                    @endforeach
                </div>

                <div style="border-top:1px solid #F0F0F0; padding-top:1.5rem; display:flex; flex-direction:column; gap:0.75rem;">
                    <div style="display:flex; justify-content:space-between; font-size:0.85rem; color:#6B6B6B;">
                        <span>Subtotal</span><span>${{ number_format($subtotal, 2) }}</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; font-size:0.85rem; color:#6B6B6B;">
                        <span>Tax (8%)</span><span>${{ number_format($tax, 2) }}</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; font-size:0.85rem; color:#6B6B6B;">
                        <span>Shipping</span><span style="color:#10B981; font-weight:600;">Complimentary</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; font-size:1.1rem; font-weight:700; color:#0D0D0D; margin-top:0.5rem; padding-top:1rem; border-top:1px solid #0D0D0D;">
                        <span>Total</span><span style="font-family:'Cormorant Garamond', serif; color:#C9A84C;">${{ number_format($total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
