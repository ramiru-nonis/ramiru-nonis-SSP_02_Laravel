<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') | Cellario — Luxury Electronics</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Livewire -->
    @livewireStyles

    <style>
        :root {
            --gold: #C9A84C;
            --black: #0D0D0D;
            --charcoal: #1A1A1A;
            --off-white: #FAFAF8;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--off-white);
            color: var(--black);
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        .luxury-nav {
            background: rgba(13, 13, 13, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(201, 168, 76, 0.2);
            padding: 1.25rem 2rem;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            font-weight: 700;
            color: white;
            text-decoration: none;
            letter-spacing: 2px;
        }

        .logo span { color: var(--gold); }

        .nav-links { display: flex; gap: 2.5rem; align-items: center; }

        .nav-links a {
            color: #A0A0A0;
            text-decoration: none;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            transition: all 0.3s ease;
        }

        .nav-links a:hover, .nav-links a.active { color: var(--gold); }

        .auth-buttons { display: flex; gap: 1.5rem; align-items: center; }

        .btn-gold {
            background: var(--gold);
            color: var(--black) !important;
            padding: 0.6rem 1.5rem;
            border-radius: 2px;
            font-weight: 700;
        }

        .btn-outline {
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 0.6rem 1.5rem;
            border-radius: 2px;
        }

        footer {
            background: var(--black);
            color: white;
            padding: 4rem 2rem;
            border-top: 1px solid rgba(201, 168, 76, 0.2);
        }
    </style>
</head>
<body>
    <nav class="luxury-nav">
        <div class="nav-container">
            <a href="/" class="logo">CELLARIO<span>.</span></a>
            
            <div class="nav-links">
                <a href="/" class="{{ request()->is('/') ? 'active' : '' }}">Home</a>
                <a href="{{ route('products.index') }}" class="{{ request()->is('products*') ? 'active' : '' }}">Collection</a>
                <a href="/about" class="{{ request()->is('about') ? 'active' : '' }}">About</a>
                <a href="/contact" class="{{ request()->is('contact') ? 'active' : '' }}">Contact</a>
                @auth
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}">Admin Portal</a>
                    @endif
                @endauth
            </div>

            <div class="auth-buttons">
                @guest
                    <a href="{{ route('login') }}" class="btn-outline">Login</a>
                    <a href="{{ route('register') }}" class="btn-gold">Sign Up</a>
                @else
                    <div style="display:flex; align-items:center; gap:1.5rem;">
                    @if(Auth::user()->role === 'customer')
                        <a href="{{ route('wishlist.index') }}" title="Wishlist">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>
                        </a>
                        <a href="{{ route('cart.index') }}" style="position:relative;" title="Cart">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
                        </a>
                        <a href="{{ route('orders.index') }}" style="font-size:0.65rem; color:var(--gold); text-decoration:none; text-transform:uppercase; letter-spacing:1px; font-weight:700; border:1px solid var(--gold); padding:0.4rem 0.8rem; border-radius:2px;">History</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" style="background:none; border:none; color:white; cursor:pointer; font-size:0.75rem; font-weight:600; text-transform:uppercase; letter-spacing:1px;">Logout</button>
                        </form>
                    </div>
                @endguest
            </div>
        </div>
    </nav>

    @yield('content')

    <footer>
        <div style="max-width:1400px; margin:0 auto; display:grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap:3rem;">
            <div>
                <div class="logo" style="margin-bottom:1.5rem;">CELLARIO<span>.</span></div>
                <p style="color:#888; font-size:0.9rem; line-height:1.6;">Defining the future of luxury electronics. Curated for the discerning eye.</p>
            </div>
            <div>
                <h4 style="font-family:'Cormorant Garamond', serif; font-size:1.25rem; margin-bottom:1.5rem; color:var(--gold);">Collection</h4>
                <ul style="list-style:none; padding:0; display:flex; flex-direction:column; gap:0.75rem;">
                    <li><a href="#" style="color:#888; text-decoration:none; font-size:0.85rem;">Smartphones</a></li>
                    <li><a href="#" style="color:#888; text-decoration:none; font-size:0.85rem;">Laptops</a></li>
                    <li><a href="#" style="color:#888; text-decoration:none; font-size:0.85rem;">Audio</a></li>
                </ul>
            </div>
            <div>
                <h4 style="font-family:'Cormorant Garamond', serif; font-size:1.25rem; margin-bottom:1.5rem; color:var(--gold);">Concierge</h4>
                <p style="color:#888; font-size:0.85rem;">Questions? Our support team is available 24/7.</p>
                <p style="color:white; font-size:0.9rem; margin-top:0.5rem; font-weight:600;">support@cellario.com</p>
                <div style="margin-top:1.5rem;">
                    <a href="/about" style="color:#888; text-decoration:none; font-size:0.85rem; display:block; margin-bottom:0.5rem;">About Us</a>
                    <a href="/contact" style="color:#888; text-decoration:none; font-size:0.85rem; display:block;">Contact Us</a>
                </div>
            </div>
        </div>
        <div style="max-width:1400px; margin:3rem auto 0; padding-top:2rem; border-top:1px solid rgba(255,255,255,0.05); text-align:center; color:#555; font-size:0.75rem;">
            &copy; {{ date('Y') }} Cellario Luxury. All rights reserved.
        </div>
    </footer>

    @livewireScripts
</body>
</html>
