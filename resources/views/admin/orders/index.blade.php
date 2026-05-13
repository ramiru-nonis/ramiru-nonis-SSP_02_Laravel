@extends('layouts.app')

@section('title', 'Order Management')

@section('content')
<style>
    .order-completed { background: #ECFDF5 !important; color: #059669 !important; }
    .order-cancelled { background: #FEF2F2 !important; color: #DC2626 !important; }
    .order-pending { background: #FFFBEB !important; color: #D97706 !important; }
</style>
<div style="background:#F3F4F6; min-height:100vh; padding:2rem 0;">
    <div style="max-width:1400px; margin:0 auto; padding:0 2rem;">
        <div style="margin-bottom:2.5rem;">
            <h1 style="font-family:'Cormorant Garamond', serif; font-size:2.5rem; margin:0; color:#0D0D0D;">Customer Orders</h1>
            <p style="color:#6B6B6B; font-size:.9rem; margin-top:.5rem;">Monitor and process sales transactions.</p>
        </div>

        @if(session('success'))
            <div style="background:#DEF7EC; color:#03543F; padding:1rem; border-radius:6px; margin-bottom:1.5rem; font-size:.9rem; border:1px solid #BCF0DA;">
                {{ session('success') }}
            </div>
        @endif

        <div style="background:white; border-radius:8px; border:1px solid #E5E7EB; box-shadow:0 1px 3px rgba(0,0,0,.05); overflow:hidden;">
            <div style="overflow-x:auto;">
                <table style="width:100%; border-collapse:collapse; text-align:left;">
                    <thead>
                        <tr style="background:#F9FAFB; border-bottom:1px solid #E5E7EB;">
                            <th style="padding:1rem 1.5rem; font-size:.75rem; color:#6B6B6B; text-transform:uppercase; letter-spacing:.05em;">Order ID</th>
                            <th style="padding:1rem 1.5rem; font-size:.75rem; color:#6B6B6B; text-transform:uppercase; letter-spacing:.05em;">Customer</th>
                            <th style="padding:1rem 1.5rem; font-size:.75rem; color:#6B6B6B; text-transform:uppercase; letter-spacing:.05em;">Product</th>
                            <th style="padding:1rem 1.5rem; font-size:.75rem; color:#6B6B6B; text-transform:uppercase; letter-spacing:.05em;">Total</th>
                            <th style="padding:1rem 1.5rem; font-size:.75rem; color:#6B6B6B; text-transform:uppercase; letter-spacing:.05em;">Status</th>
                            <th style="padding:1rem 1.5rem; font-size:.75rem; color:#6B6B6B; text-transform:uppercase; letter-spacing:.05em; text-align:right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr style="border-bottom:1px solid #F3F4F6;">
                            <td style="padding:1.25rem 1.5rem; font-size:.875rem; color:#1A1A1A; font-weight:600;">#ORD-{{ $order->id }}</td>
                            <td style="padding:1.25rem 1.5rem;">
                                <div style="font-size:.875rem; font-weight:500; color:#1A1A1A;">{{ $order->customer->firstName }} {{ $order->customer->lastName }}</div>
                                <div style="font-size:.75rem; color:#6B6B6B;">{{ $order->customer->email }}</div>
                            </td>
                            <td style="padding:1.25rem 1.5rem; font-size:.875rem; color:#374151;">
                                {{ $order->product->model_name }} (x{{ $order->quantity }})
                            </td>
                            <td style="padding:1.25rem 1.5rem; font-size:.875rem; color:#0D0D0D; font-weight:700;">
                                ${{ number_format($order->price * $order->quantity, 2) }}
                            </td>
                            <td style="padding:1.25rem 1.5rem;">
                                <span class="order-{{ $order->status }}" style="padding:.25rem .75rem; border-radius:9999px; font-size:.75rem; font-weight:600; text-transform:capitalize;">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td style="padding:1.25rem 1.5rem; text-align:right;">
                                <a href="{{ route('admin.orders.show', $order->id) }}" style="color:#C9A84C; text-decoration:none; font-size:.875rem; font-weight:600;">View Details</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" style="padding:3rem 1.5rem; text-align:center; color:#9CA3AF; font-size:.9rem;">No orders have been placed yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
