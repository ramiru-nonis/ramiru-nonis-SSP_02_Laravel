@extends('layouts.luxury')

@section('title', 'Products — Luxury Electronics')

@section('content')
<main style="min-height:100vh;background:#FAFAF8;">
  <!-- Page Header -->
  <div style="background:#0D0D0D;padding:3rem 2rem;border-bottom:1px solid rgba(201,168,76,.15);">
    <div style="max-width:1400px;margin:0 auto;">
      <div style="font-size:.65rem;letter-spacing:.25em;color:#C9A84C;text-transform:uppercase;font-weight:600;margin-bottom:.5rem;">Exclusive Collection</div>
      <h1 style="font-family:'Cormorant Garamond',serif;font-size:2.5rem;font-weight:600;color:white;letter-spacing:.02em;">Luxury Products</h1>
    </div>
  </div>

  <div style="max-width:1400px;margin:0 auto;padding:2.5rem 2rem;">
    @livewire('product-search')
  </div>
</main>
@endsection