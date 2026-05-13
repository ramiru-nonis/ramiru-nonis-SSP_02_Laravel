@extends('layouts.luxury')

@section('title', 'Contact Us — Cellario Luxury')

@section('content')
<main style="min-height:100vh;background:#FAFAF8;padding:5rem 2rem;">
  <div style="max-width:1200px;margin:0 auto;">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:5rem;">
      <div>
        <div style="font-size:.7rem;letter-spacing:.3em;color:#C9A84C;text-transform:uppercase;font-weight:600;margin-bottom:1rem;">Get in Touch</div>
        <h1 style="font-family:'Cormorant Garamond',serif;font-size:3rem;font-weight:600;color:#0D0D0D;margin-bottom:2rem;">How can we assist you?</h1>
        
        <div style="display:flex;flex-direction:column;gap:2rem;">
          <div>
            <h4 style="font-size:.75rem;text-transform:uppercase;letter-spacing:.1em;color:#9CA3AF;margin-bottom:.5rem;">Global Headquarters</h4>
            <p style="font-size:.95rem;color:#1A1A1A;line-height:1.6;">123 Luxury Avenue, Suite 500<br>New York, NY 10001</p>
          </div>
          <div>
            <h4 style="font-size:.75rem;text-transform:uppercase;letter-spacing:.1em;color:#9CA3AF;margin-bottom:.5rem;">Client Services</h4>
            <p style="font-size:.95rem;color:#1A1A1A;">concierge@cellario.com<br>+1 (800) LUX-TECH</p>
          </div>
        </div>
      </div>
      
      <div style="background:white;padding:3rem;border:1px solid #F0F0F0;border-radius:4px;box-shadow:0 8px 32px rgba(0,0,0,.04);">
        <form style="display:flex;flex-direction:column;gap:1.5rem;">
          <div>
            <label style="display:block;font-size:.7rem;text-transform:uppercase;letter-spacing:.1em;color:#6B6B6B;margin-bottom:.5rem;">Full Name</label>
            <input type="text" style="width:100%;padding:.75rem;border:1px solid #E0E0E0;border-radius:2px;outline:none;font-family:inherit;">
          </div>
          <div>
            <label style="display:block;font-size:.7rem;text-transform:uppercase;letter-spacing:.1em;color:#6B6B6B;margin-bottom:.5rem;">Email Address</label>
            <input type="email" style="width:100%;padding:.75rem;border:1px solid #E0E0E0;border-radius:2px;outline:none;font-family:inherit;">
          </div>
          <div>
            <label style="display:block;font-size:.7rem;text-transform:uppercase;letter-spacing:.1em;color:#6B6B6B;margin-bottom:.5rem;">Message</label>
            <textarea rows="4" style="width:100%;padding:.75rem;border:1px solid #E0E0E0;border-radius:2px;outline:none;font-family:inherit;resize:none;"></textarea>
          </div>
          <button type="submit" style="padding:1rem;background:#0D0D0D;color:#C9A84C;font-size:.8rem;font-weight:700;letter-spacing:.15em;text-transform:uppercase;border:none;cursor:pointer;border-radius:2px;transition:all .3s;" onmouseover="this.style.background='#C9A84C';this.style.color='#0D0D0D'" onmouseout="this.style.background='#0D0D0D';this.style.color='#C9A84C'">Send Message</button>
        </form>
      </div>
    </div>
  </div>
</main>
@endsection
