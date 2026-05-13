@extends('layouts.luxury')

@section('title', 'Shopping Cart')

@section('content')
<main style="min-height:100vh;background:#FAFAF8;padding:3rem 2rem;">
  <div style="max-width:1200px;margin:0 auto;">
    <div style="margin-bottom:2rem;">
      <h1 style="font-family:'Cormorant Garamond',serif;font-size:2rem;font-weight:600;color:#0D0D0D;">Your Cart</h1>
      <p style="font-size:.85rem;color:#9CA3AF;margin-top:.25rem;">
        {{ count($items) }} item{{ count($items) !== 1 ? 's' : '' }} ·
        <a href="{{ route('products.index') }}" style="color:#C9A84C;text-decoration:none;">Continue Shopping</a>
      </p>
    </div>

    @if ($items->count() > 0)
    <div style="display:grid;grid-template-columns:2fr 1fr;gap:2.5rem;align-items:start;" id="cartGrid">
      <!-- Cart Items -->
      <div style="display:flex;flex-direction:column;gap:1rem;">
        @foreach($items as $item)
          @php
            $img = $item->product->mainImage ? $item->product->mainImage->image_path : 'https://placehold.co/160x120/1A1A1A/C9A84C?text='.urlencode($item->product->brand);
          @endphp
          <div style="background:white;border:1px solid #F0F0F0;border-radius:4px;padding:1.5rem;display:flex;gap:1.25rem;align-items:center;transition:border-color .2s;" onmouseover="this.style.borderColor='rgba(201,168,76,.3)'" onmouseout="this.style.borderColor='#F0F0F0'">
            <div style="width:100px;height:80px;flex-shrink:0;border-radius:2px;overflow:hidden;background:#F8F8F8;">
              <img src="{{ $img }}" alt="{{ $item->product->model_name }}" style="width:100%;height:100%;object-fit:cover;">
            </div>
            <div style="flex:1;min-width:0;">
              <div style="font-size:.65rem;letter-spacing:.1em;color:#9CA3AF;text-transform:uppercase;">{{ $item->product->brand }}</div>
              <h3 style="font-weight:600;color:#1A1A1A;font-size:.95rem;margin:.25rem 0 .5rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $item->product->model_name }}</h3>
              <div style="font-size:.8rem;color:#6B6B6B;">Qty: {{ $item->quantity }}</div>
            </div>
            <div style="text-align:right;flex-shrink:0;">
              <div style="font-family:'Cormorant Garamond',serif;font-size:1.2rem;font-weight:700;color:#C9A84C;margin-bottom:.5rem;">${{ number_format($item->product->price * $item->quantity, 2) }}</div>
              <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" style="background:none;border:none;cursor:pointer;font-size:.75rem;color:#9CA3AF;text-decoration:none;transition:color .2s;padding:0;" onmouseover="this.style.color='#EF4444'" onmouseout="this.style.color='#9CA3AF'">Remove</button>
              </form>
            </div>
          </div>
        @endforeach
      </div>

      <!-- Order Summary -->
      <div style="background:white;border:1px solid #F0F0F0;border-radius:4px;padding:2rem;position:sticky;top:88px;">
        <h3 style="font-family:'Cormorant Garamond',serif;font-size:1.35rem;font-weight:600;color:#0D0D0D;margin-bottom:1.5rem;padding-bottom:1rem;border-bottom:1px solid #F0F0F0;">Order Summary</h3>
        <div style="display:flex;flex-direction:column;gap:.875rem;margin-bottom:1.5rem;">
          <div style="display:flex;justify-content:space-between;font-size:.875rem;color:#6B6B6B;">
            <span>Subtotal</span><span style="color:#1A1A1A;">${{ number_format($subtotal, 2) }}</span>
          </div>
          <div style="display:flex;justify-content:space-between;font-size:.875rem;color:#6B6B6B;">
            <span>Tax (8%)</span><span style="color:#1A1A1A;">${{ number_format($tax, 2) }}</span>
          </div>
          <div style="display:flex;justify-content:space-between;font-size:.875rem;color:#6B6B6B;">
            <span>Shipping</span><span style="color:#10B981;font-weight:500;">Free</span>
          </div>
          <div style="display:flex;justify-content:space-between;font-size:1rem;font-weight:700;color:#0D0D0D;padding-top:.75rem;border-top:1px solid #F0F0F0;">
            <span>Total</span>
            <span style="font-family:'Cormorant Garamond',serif;font-size:1.25rem;color:#C9A84C;">${{ number_format($total, 2) }}</span>
          </div>
        </div>
        <a href="{{ url('/checkout') }}" style="display:block;padding:1rem;background:#0D0D0D;color:#C9A84C;font-size:.8rem;font-weight:700;letter-spacing:.15em;text-transform:uppercase;text-decoration:none;text-align:center;border-radius:2px;transition:all .3s;" onmouseover="this.style.background='#C9A84C';this.style.color='#0D0D0D'" onmouseout="this.style.background='#0D0D0D';this.style.color='#C9A84C'">Proceed to Checkout</a>
        <a href="{{ route('products.index') }}" style="display:block;margin-top:.75rem;padding:.875rem;border:1px solid #F0F0F0;color:#6B6B6B;font-size:.8rem;font-weight:600;letter-spacing:.1em;text-transform:uppercase;text-decoration:none;text-align:center;border-radius:2px;transition:all .2s;" onmouseover="this.style.borderColor='#C9A84C';this.style.color='#C9A84C'" onmouseout="this.style.borderColor='#F0F0F0';this.style.color='#6B6B6B'">Continue Shopping</a>
        <!-- Warranty Note -->
        <div style="margin-top:1.25rem;padding:1rem;background:#F8F5EF;border-radius:4px;">
          <div style="font-size:.7rem;font-weight:600;color:#C9A84C;letter-spacing:.08em;text-transform:uppercase;margin-bottom:.35rem;">Warranty Included</div>
          <p style="font-size:.75rem;color:#9CA3AF;line-height:1.6;">All Cellario products include standard warranty coverage and authenticity certificate.</p>
        </div>
      </div>
    </div>
    @else
    <div style="text-align:center;padding:6rem 2rem;background:white;border:1px solid #F0F0F0;border-radius:4px;">
      <div style="font-size:4rem;margin-bottom:1.25rem;">🛒</div>
      <h3 style="font-family:'Cormorant Garamond',serif;font-size:1.75rem;color:#0D0D0D;margin-bottom:.5rem;">Your Cart is Empty</h3>
      <p style="font-size:.875rem;color:#6B6B6B;margin-bottom:2rem;">Discover our exclusive luxury collection and add your favorite items.</p>
      <a href="{{ route('products.index') }}" style="display:inline-block;padding:.875rem 2.5rem;background:#C9A84C;color:#0D0D0D;font-size:.8rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;text-decoration:none;border-radius:2px;">Browse Products</a>
    </div>
    @endif
  </div>
</main>
<style>
  #cartGrid { grid-template-columns: 2fr 1fr; }
  @media(max-width:768px){ #cartGrid { grid-template-columns: 1fr; } }
</style>
@endsection
