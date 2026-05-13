@extends('layouts.luxury')

@section('title', 'Sign In')

@section('content')
<div style="min-height:85vh; display:flex; align-items:center; justify-content:center; background:#FAFAF8; padding:3rem 2rem;">
    <div style="width:100%; max-width:450px;">
        <div style="text-align:center; margin-bottom:3rem;">
            <div style="font-family:'Cormorant Garamond', serif; font-size:2.5rem; font-weight:700; color:#0D0D0D; margin-bottom:1rem;">Welcome Back</div>
            <p style="color:#6B6B6B; font-size:0.9rem; letter-spacing:0.5px;">Please sign in to your exclusive account.</p>
        </div>

        @if ($errors->any())
            <div style="background:#FEF2F2; color:#DC2626; padding:1.25rem; border-radius:4px; margin-bottom:2rem; font-size:0.85rem; border:1px solid #FEE2E2;">
                <ul style="margin:0; padding:0; list-style:none;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div style="background:white; border:1px solid #F0F0F0; border-radius:8px; padding:3rem; box-shadow:0 20px 25px -5px rgba(0,0,0,0.05);">
            <form method="POST" action="{{ route('login') }}" style="display:flex; flex-direction:column; gap:1.75rem;">
                @csrf
                
                <div style="display:flex; flex-direction:column; gap:0.6rem;">
                    <label style="font-size:0.7rem; font-weight:700; text-transform:uppercase; letter-spacing:1px; color:#9CA3AF;">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                        style="padding:0.875rem; border:1px solid #E5E7EB; border-radius:4px; outline:none; font-size:0.95rem; transition:border-color 0.3s;"
                        onfocus="this.style.borderColor='#C9A84C'">
                </div>

                <div style="display:flex; flex-direction:column; gap:0.6rem;">
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <label style="font-size:0.7rem; font-weight:700; text-transform:uppercase; letter-spacing:1px; color:#9CA3AF;">Password</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" style="font-size:0.75rem; color:#C9A84C; text-decoration:none; font-weight:600;">Forgot?</a>
                        @endif
                    </div>
                    <input type="password" name="password" required
                        style="padding:0.875rem; border:1px solid #E5E7EB; border-radius:4px; outline:none; font-size:0.95rem; transition:border-color 0.3s;"
                        onfocus="this.style.borderColor='#C9A84C'">
                </div>

                <div style="display:flex; align-items:center;">
                    <label style="display:flex; align-items:center; cursor:pointer; font-size:0.85rem; color:#6B6B6B;">
                        <input type="checkbox" name="remember" style="margin-right:0.6rem; accent-color:#C9A84C;"> Remember my account
                    </label>
                </div>

                <button type="submit" style="margin-top:1rem; padding:1.1rem; background:#0D0D0D; color:white; border:none; border-radius:4px; font-size:0.8rem; font-weight:700; text-transform:uppercase; letter-spacing:2px; cursor:pointer; transition:all 0.3s;" onmouseover="this.style.background='#C9A84C'; this.style.color='#0D0D0D'" onmouseout="this.style.background='#0D0D0D'; this.style.color='white'">
                    Sign In
                </button>

                <div style="text-align:center; margin-top:1.5rem; font-size:0.85rem; color:#6B6B6B;">
                    Don't have an account? <a href="{{ route('register') }}" style="color:#C9A84C; text-decoration:none; font-weight:600;">Join Now</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
