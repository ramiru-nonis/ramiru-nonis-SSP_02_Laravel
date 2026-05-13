@extends('layouts.luxury')

@section('title', 'Your Private Wishlist')

@section('content')
<main style="min-height:100vh; background:#FAFAF8; padding:5rem 2rem;">
    <div style="max-width:1100px; margin:0 auto;">
        <div style="margin-bottom:4rem; display:flex; justify-content:space-between; align-items:flex-end;">
            <div>
                <div style="font-size:.7rem; letter-spacing:.3em; color:#C9A84C; text-transform:uppercase; font-weight:600; margin-bottom:1rem;">Favorites</div>
                <h1 style="font-family:'Cormorant Garamond', serif; font-size:3rem; font-weight:600; color:#0D0D0D;">Saved Acquisitions</h1>
                <p style="color:#6B6B6B; margin-top:0.5rem;">Curate your future collection of world-class technology.</p>
            </div>
            <a href="{{ route('products.index') }}" style="color:#C9A84C; font-size:0.8rem; font-weight:600; text-transform:uppercase; letter-spacing:1px; text-decoration:none;">Add More Items</a>
        </div>

        @if($favorites->count() > 0)
            <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap:2.5rem;">
                @foreach($favorites as $fav)
                    @php
                        $product = $fav->product;
                        $img = $product->mainImage ? $product->mainImage->image_path : 'https://placehold.co/400x300/1A1A1A/C9A84C?text='.urlencode($product->brand);
                    @endphp
                    <div style="background:white; border:1px solid #F0F0F0; border-radius:4px; overflow:hidden; transition:all 0.3s;" onmouseover="this.style.borderColor='#C9A84C'; this.style.transform='translateY(-5px)'" onmouseout="this.style.borderColor='#F0F0F0'; this.style.transform=''">
                        <div style="height:220px; overflow:hidden; background:#F8F8F8; position:relative;">
                            <img src="{{ $img }}" alt="{{ $product->model_name }}" style="width:100%; height:100%; object-fit:cover;">
                            <form action="{{ route('wishlist.toggle') }}" method="POST" style="position:absolute; top:1rem; right:1rem;">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <button type="submit" style="background:white; width:36px; height:36px; border-radius:50%; border:none; display:flex; align-items:center; justify-content:center; cursor:pointer; box-shadow:0 4px 10px rgba(0,0,0,0.1); color:#EF4444;">
                                    <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                                </button>
                            </form>
                        </div>
                        <div style="padding:1.5rem;">
                            <div style="font-size:0.65rem; color:#9CA3AF; letter-spacing:1px; text-transform:uppercase; margin-bottom:0.5rem;">{{ $product->brand }}</div>
                            <h3 style="font-family:'Cormorant Garamond', serif; font-size:1.4rem; font-weight:600; color:#0D0D0D; margin-bottom:1rem;">{{ $product->model_name }}</h3>
                            <div style="display:flex; justify-content:space-between; align-items:center;">
                                <div style="font-family:'Cormorant Garamond', serif; font-size:1.25rem; font-weight:700; color:#C9A84C;">${{ number_format($product->price, 2) }}</div>
                                <a href="{{ route('products.show', $product->id) }}" style="font-size:0.75rem; font-weight:700; color:#0D0D0D; text-decoration:none; text-transform:uppercase; letter-spacing:1px; border-bottom:1px solid #0D0D0D;">View Details</a>
                            </div>
                            
                            <form action="{{ route('cart.add') }}" method="POST" style="margin-top:1.5rem;">
                                @csrf
                                <input type="hidden" name="id" value="{{ $product->id }}">
                                <input type="hidden" name="qty" value="1">
                                <button type="submit" style="width:100%; padding:0.875rem; background:#0D0D0D; color:#C9A84C; border:none; border-radius:2px; font-size:0.75rem; font-weight:700; text-transform:uppercase; letter-spacing:1px; cursor:pointer; transition:all 0.3s;" onmouseover="this.style.background='#C9A84C'; this.style.color='#0D0D0D'" onmouseout="this.style.background='#0D0D0D'; this.style.color='#C9A84C'">
                                    Add to Cart
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div style="text-align:center; padding:6rem 2rem; background:white; border:1px solid #F0F0F0; border-radius:4px;">
                <div style="font-size:4rem; margin-bottom:1.5rem;">✨</div>
                <h3 style="font-family:'Cormorant Garamond', serif; font-size:1.75rem; color:#0D0D0D; margin-bottom:0.5rem;">Your Wishlist is Empty</h3>
                <p style="color:#6B6B6B; margin-bottom:2.5rem;">Save the world's most exclusive electronics to your private selection.</p>
                <a href="{{ route('products.index') }}" style="display:inline-block; padding:1rem 3rem; background:#C9A84C; color:#0D0D0D; font-size:0.8rem; font-weight:700; text-transform:uppercase; letter-spacing:1px; text-decoration:none; border-radius:2px;">Discover More</a>
            </div>
        @endif
    </div>
</main>
@endsection
