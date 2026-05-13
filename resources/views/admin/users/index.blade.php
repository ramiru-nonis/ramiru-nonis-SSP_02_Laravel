@extends('layouts.app')

@section('title', 'User Administration')

@section('content')
<div style="background:#F3F4F6; min-height:100vh; padding:2rem 0;">
    <div style="max-width:1400px; margin:0 auto; padding:0 2rem;">
        <div style="margin-bottom:2.5rem;">
            <h1 style="font-family:'Cormorant Garamond', serif; font-size:2.5rem; margin:0; color:#0D0D0D;">Customer Directory</h1>
            <p style="color:#6B6B6B; font-size:.9rem; margin-top:.5rem;">Manage and overview your registered customer base.</p>
        </div>

        <div style="background:white; border-radius:8px; border:1px solid #E5E7EB; box-shadow:0 1px 3px rgba(0,0,0,.05); overflow:hidden;">
            <div style="overflow-x:auto;">
                <table style="width:100%; border-collapse:collapse; text-align:left;">
                    <thead>
                        <tr style="background:#F9FAFB; border-bottom:1px solid #E5E7EB;">
                            <th style="padding:1rem 1.5rem; font-size:.75rem; color:#6B6B6B; text-transform:uppercase; letter-spacing:.05em;">Customer</th>
                            <th style="padding:1rem 1.5rem; font-size:.75rem; color:#6B6B6B; text-transform:uppercase; letter-spacing:.05em;">Email</th>
                            <th style="padding:1rem 1.5rem; font-size:.75rem; color:#6B6B6B; text-transform:uppercase; letter-spacing:.05em;">Joined Date</th>
                            <th style="padding:1rem 1.5rem; font-size:.75rem; color:#6B6B6B; text-transform:uppercase; letter-spacing:.05em;">Orders</th>
                            <th style="padding:1rem 1.5rem; font-size:.75rem; color:#6B6B6B; text-transform:uppercase; letter-spacing:.05em; text-align:right;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                        <tr style="border-bottom:1px solid #F3F4F6;">
                            <td style="padding:1.25rem 1.5rem;">
                                <div style="display:flex; align-items:center; gap:1rem;">
                                    <div style="width:40px; height:40px; border-radius:50%; background:#F3F4F6; display:flex; align-items:center; justify-content:center; border:1px solid #E5E7EB;">
                                        @if($user->image_path)
                                            <img src="{{ $user->image_path }}" alt="" style="width:100%; height:100%; border-radius:50%; object-fit:cover;">
                                        @else
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#9CA3AF" stroke-width="2"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                        @endif
                                    </div>
                                    <div style="font-size:.875rem; font-weight:600; color:#1A1A1A;">{{ $user->firstName }} {{ $user->lastName }}</div>
                                </div>
                            </td>
                            <td style="padding:1.25rem 1.5rem; font-size:.875rem; color:#374151;">{{ $user->email }}</td>
                            <td style="padding:1.25rem 1.5rem; font-size:.875rem; color:#6B6B6B;">{{ $user->created_at->format('M d, Y') }}</td>
                            <td style="padding:1.25rem 1.5rem; font-size:.875rem; color:#1A1A1A; font-weight:500;">{{ $user->orders()->count() }} orders</td>
                            <td style="padding:1.25rem 1.5rem; text-align:right;">
                                <span style="padding:.25rem .75rem; background:#ECFDF5; color:#059669; border-radius:9999px; font-size:.75rem; font-weight:600;">Active</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" style="padding:3rem 1.5rem; text-align:center; color:#9CA3AF; font-size:.9rem;">No customers found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
