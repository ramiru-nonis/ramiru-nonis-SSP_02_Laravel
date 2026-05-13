<div>
    <div style="display:flex; flex-direction:column; gap:2rem; margin-bottom:3rem;">
        <div style="display:flex; flex-wrap:wrap; gap:1.5rem; align-items:center; background:white; padding:1.5rem; border-radius:12px; border:1px solid #E5E7EB; box-shadow:0 4px 6px -1px rgba(0,0,0,.05);">
            <!-- Search Input -->
            <div style="flex:1; min-width:300px; position:relative;">
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search brands or models..." 
                    style="width:100%; padding:.8rem 1rem .8rem 3rem; border:1px solid #D1D5DB; border-radius:8px; font-size:.95rem; outline:none; transition:all .2s;"
                    onfocus="this.style.borderColor='#C9A84C'; this.style.boxShadow='0 0 0 3px rgba(201,168,76,.1)'">
                <div style="position:absolute; left:1rem; top:50%; transform:translateY(-50%); color:#9CA3AF;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                </div>
            </div>

            <!-- Category Filter -->
            <div style="display:flex; gap:.75rem;">
                <button wire:click="$set('category', '')" style="padding:.6rem 1.2rem; border-radius:9999px; font-size:.85rem; font-weight:600; cursor:pointer; transition:all .2s; {{ $category == '' ? 'background:#0D0D0D; color:white; border:none;' : 'background:white; color:#6B6B6B; border:1px solid #D1D5DB;' }}">
                    All
                </button>
                @foreach(['smartphone', 'laptop', 'audio', 'accessory'] as $cat)
                <button wire:click="$set('category', '{{ $cat }}')" style="padding:.6rem 1.2rem; border-radius:9999px; font-size:.85rem; font-weight:600; cursor:pointer; transition:all .2s; text-transform:capitalize; {{ $category == $cat ? 'background:#0D0D0D; color:white; border:none;' : 'background:white; color:#6B6B6B; border:1px solid #D1D5DB;' }}">
                    {{ $cat }}
                </button>
                @endforeach
            </div>
        </div>

        <div style="display:flex; justify-content:space-between; align-items:center;">
            <p style="color:#6B6B6B; font-size:.9rem; font-weight:500;">Showing <strong>{{ count($products) }}</strong> exquisite items</p>
            <div wire:loading style="color:#C9A84C; font-size:.8rem; font-weight:700; text-transform:uppercase; letter-spacing:.1em;">Refining results...</div>
        </div>
    </div>

    <!-- Product Grid -->
    <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(300px, 1fr)); gap:2.5rem;">
        @forelse($products as $product)
        <div style="background:white; border-radius:16px; overflow:hidden; border:1px solid #E5E7EB; transition:all .4s cubic-bezier(0.4, 0, 0.2, 1); cursor:pointer;" onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 20px 25px -5px rgba(0,0,0,.1)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
            <a href="{{ route('products.show', $product->id) }}" style="text-decoration:none; color:inherit;">
                <div style="height:320px; background:#F9FAFB; display:flex; align-items:center; justify-content:center; padding:2rem; position:relative;">
                    <img src="{{ $product->mainImage->image_path ?? '' }}" alt="" style="max-width:100%; max-height:100%; object-fit:contain;">
                    <div style="position:absolute; top:1.5rem; right:1.5rem; background:rgba(255,255,255,.9); padding:.5rem 1rem; border-radius:9999px; font-size:.75rem; font-weight:700; color:#0D0D0D; backdrop-filter:blur(4px); border:1px solid rgba(0,0,0,.05);">
                        {{ ucfirst($product->category) }}
                    </div>
                </div>
                <div style="padding:2rem;">
                    <div style="font-size:.75rem; font-weight:700; color:#C9A84C; text-transform:uppercase; letter-spacing:.15em; margin-bottom:.5rem;">{{ $product->brand }}</div>
                    <h3 style="font-family:'Cormorant Garamond', serif; font-size:1.5rem; margin:0 0 1rem 0; color:#0D0D0D; line-height:1.2;">{{ $product->model_name }}</h3>
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-top:1.5rem; padding-top:1.5rem; border-top:1px solid #F3F4F6;">
                        <span style="font-size:1.25rem; font-weight:700; color:#0D0D0D;">${{ number_format($product->price, 2) }}</span>
                        <span style="font-size:.8rem; color:#6B6B6B; font-weight:600; display:flex; align-items:center; gap:.4rem;">
                            View Details <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </span>
                    </div>
                </div>
            </a>
        </div>
        @empty
        <div style="grid-column:1/-1; text-align:center; padding:5rem 2rem; background:white; border-radius:16px; border:1px dashed #D1D5DB;">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#9CA3AF" stroke-width="1.5" style="margin-bottom:1rem;"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/><path d="M8 11h6"/></svg>
            <h3 style="font-family:'Cormorant Garamond', serif; font-size:1.75rem; margin:0; color:#1A1A1A;">No masterpieces found</h3>
            <p style="color:#6B6B6B; margin-top:.5rem;">Try refining your search to discover our luxury collection.</p>
        </div>
        @endforelse
    </div>
</div>
