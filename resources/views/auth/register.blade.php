@extends('layouts.luxury')

@section('title', 'Join Cellario')

@section('content')
<div style="min-height:90vh; display:flex; align-items:center; justify-content:center; background:#FAFAF8; padding:3rem 2rem;">
    <div style="width:100%; max-width:500px;">
        <div style="text-align:center; margin-bottom:3rem;">
            <div style="font-family:'Cormorant Garamond', serif; font-size:2.5rem; font-weight:700; color:#0D0D0D; margin-bottom:1rem;">Create Your Account</div>
            <p style="color:#6B6B6B; font-size:0.9rem; letter-spacing:0.5px;">Begin your journey into the world of luxury electronics.</p>
        </div>

        @if ($errors->any())
            <div style="background:#FEF2F2; color:#DC2626; padding:1.25rem; border-radius:4px; margin-bottom:2rem; font-size:0.85rem; border:1px solid #FEE2E2;">
                <ul style="margin:0; padding-left:1.25rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div style="background:white; border:1px solid #F0F0F0; border-radius:8px; padding:3rem; box-shadow:0 20px 25px -5px rgba(0,0,0,0.05);">
            <form method="POST" action="{{ route('register') }}" style="display:flex; flex-direction:column; gap:1.75rem;">
                @csrf
                
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5rem;">
                    <div style="display:flex; flex-direction:column; gap:0.6rem;">
                        <label style="font-size:0.7rem; font-weight:700; text-transform:uppercase; letter-spacing:1px; color:#9CA3AF;">First Name</label>
                        <input type="text" name="firstName" value="{{ old('firstName') }}" required autofocus
                            style="padding:0.875rem; border:1px solid #E5E7EB; border-radius:4px; outline:none; font-size:0.95rem; transition:border-color 0.3s;"
                            onfocus="this.style.borderColor='#C9A84C'">
                    </div>
                    <div style="display:flex; flex-direction:column; gap:0.6rem;">
                        <label style="font-size:0.7rem; font-weight:700; text-transform:uppercase; letter-spacing:1px; color:#9CA3AF;">Last Name</label>
                        <input type="text" name="lastName" value="{{ old('lastName') }}" required
                            style="padding:0.875rem; border:1px solid #E5E7EB; border-radius:4px; outline:none; font-size:0.95rem; transition:border-color 0.3s;"
                            onfocus="this.style.borderColor='#C9A84C'">
                    </div>
                </div>

                <div style="display:flex; flex-direction:column; gap:0.6rem;">
                    <label style="font-size:0.7rem; font-weight:700; text-transform:uppercase; letter-spacing:1px; color:#9CA3AF;">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        style="padding:0.875rem; border:1px solid #E5E7EB; border-radius:4px; outline:none; font-size:0.95rem; transition:border-color 0.3s;"
                        onfocus="this.style.borderColor='#C9A84C'">
                </div>

                <div style="display:flex; flex-direction:column; gap:0.6rem;">
                    <label style="font-size:0.7rem; font-weight:700; text-transform:uppercase; letter-spacing:1px; color:#9CA3AF;">Password</label>
                    <input type="password" name="password" required
                        style="padding:0.875rem; border:1px solid #E5E7EB; border-radius:4px; outline:none; font-size:0.95rem; transition:border-color 0.3s;"
                        onfocus="this.style.borderColor='#C9A84C'">
                </div>

                <div style="display:flex; flex-direction:column; gap:0.6rem;">
                    <label style="font-size:0.7rem; font-weight:700; text-transform:uppercase; letter-spacing:1px; color:#9CA3AF;">Confirm Password</label>
                    <input type="password" name="password_confirmation" required
                        style="padding:0.875rem; border:1px solid #E5E7EB; border-radius:4px; outline:none; font-size:0.95rem; transition:border-color 0.3s;"
                        onfocus="this.style.borderColor='#C9A84C'">
                </div>

                <button type="submit" style="margin-top:1rem; padding:1.1rem; background:#0D0D0D; color:white; border:none; border-radius:4px; font-size:0.8rem; font-weight:700; text-transform:uppercase; letter-spacing:2px; cursor:pointer; transition:all 0.3s;" onmouseover="this.style.background='#C9A84C'; this.style.color='#0D0D0D'" onmouseout="this.style.background='#0D0D0D'; this.style.color='#white'">
                    Create Account
                </button>

                <div style="text-align:center; margin-top:1.5rem; font-size:0.85rem; color:#6B6B6B;">
                    Already have an account? <a href="{{ route('login') }}" style="color:#C9A84C; text-decoration:none; font-weight:600;">Sign In</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
