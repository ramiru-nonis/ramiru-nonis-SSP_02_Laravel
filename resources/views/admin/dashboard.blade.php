@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<style>
    .stock-low { color: #EF4444 !important; }
    .stock-normal { color: #0D0D0D !important; }
</style>
<div style="background:#F3F4F6; min-height:100vh; padding:2rem 0;">
    <div style="max-width:1400px; margin:0 auto; padding:0 2rem;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2.5rem;">
            <div>
                <h1 style="font-family:'Cormorant Garamond', serif; font-size:2.5rem; margin:0; color:#0D0D0D;">Administration Overview</h1>
                <p style="color:#6B6B6B; font-size:.9rem; margin-top:.5rem;">Welcome back, {{ auth()->user()->firstName }}. Here's what's happening today.</p>
            </div>
            <div style="display:flex; gap:1rem;">
                <a href="{{ route('admin.products') }}" style="padding:.7rem 1.5rem; background:white; border:1px solid #E5E7EB; color:#374151; text-decoration:none; border-radius:4px; font-size:.8rem; font-weight:600; text-transform:uppercase; letter-spacing:.05em; transition:all .2s;">Manage Catalog</a>
                <a href="{{ route('admin.products.create') }}" style="padding:.7rem 1.5rem; background:#C9A84C; border:none; color:white; border-radius:4px; font-size:.8rem; font-weight:600; text-transform:uppercase; letter-spacing:.05em; text-decoration:none; cursor:pointer; box-shadow:0 4px 6px -1px rgba(201,168,76,.2);">Add Product</a>
            </div>
        </div>

        <!-- Admin Navigation -->
        <div style="background:white; padding:1rem 2rem; border-radius:8px; border:1px solid #E5E7EB; margin-bottom:2.5rem; display:flex; gap:2rem;">
            <a href="{{ route('admin.dashboard') }}" style="color:#C9A84C; font-weight:700; text-decoration:none; font-size:.8rem; text-transform:uppercase; letter-spacing:.1em;">Dashboard</a>
            <a href="{{ route('admin.products') }}" style="color:#6B6B6B; font-weight:600; text-decoration:none; font-size:.8rem; text-transform:uppercase; letter-spacing:.1em; transition:color .2s;" onmouseover="this.style.color='#C9A84C'" onmouseout="this.style.color='#6B6B6B'">Products</a>
            <a href="{{ route('admin.orders') }}" style="color:#6B6B6B; font-weight:600; text-decoration:none; font-size:.8rem; text-transform:uppercase; letter-spacing:.1em; transition:color .2s;" onmouseover="this.style.color='#C9A84C'" onmouseout="this.style.color='#6B6B6B'">Orders</a>
            <a href="{{ route('admin.users') }}" style="color:#6B6B6B; font-weight:600; text-decoration:none; font-size:.8rem; text-transform:uppercase; letter-spacing:.1em; transition:color .2s;" onmouseover="this.style.color='#C9A84C'" onmouseout="this.style.color='#6B6B6B'">Users</a>
        </div>

        <!-- Stats Grid -->
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:1.5rem; margin-bottom:3rem;">
            <div style="background:white; padding:2rem; border-radius:8px; box-shadow:0 1px 3px rgba(0,0,0,.05); border:1px solid #E5E7EB;">
                <div style="display:flex; justify-content:space-between; align-items:start;">
                    <div>
                        <span style="color:#6B6B6B; font-size:.75rem; text-transform:uppercase; letter-spacing:.1em; font-weight:600;">Total Revenue</span>
                        <h3 style="font-size:1.75rem; margin:.5rem 0; color:#0D0D0D;">${{ number_format($stats['total_revenue'], 2) }}</h3>
                    </div>
                    <div style="background:rgba(201,168,76,.1); padding:.5rem; border-radius:6px;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#C9A84C" stroke-width="2"><path d="M12 1v22M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
                    </div>
                </div>
                <div style="margin-top:1rem; display:flex; align-items:center; gap:.5rem; color:#10B981; font-size:.8rem; font-weight:500;">
                    <span>+12.5%</span>
                    <span style="color:#9CA3AF; font-weight:400;">vs last month</span>
                </div>
            </div>

            <div style="background:white; padding:2rem; border-radius:8px; box-shadow:0 1px 3px rgba(0,0,0,.05); border:1px solid #E5E7EB;">
                <div style="display:flex; justify-content:space-between; align-items:start;">
                    <div>
                        <span style="color:#6B6B6B; font-size:.75rem; text-transform:uppercase; letter-spacing:.1em; font-weight:600;">Total Orders</span>
                        <h3 style="font-size:1.75rem; margin:.5rem 0; color:#0D0D0D;">{{ $stats['total_orders'] }}</h3>
                    </div>
                    <div style="background:rgba(59,130,246,.1); padding:.5rem; border-radius:6px;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#3B82F6" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
                    </div>
                </div>
                <div style="margin-top:1rem; display:flex; align-items:center; gap:.5rem; color:#10B981; font-size:.8rem; font-weight:500;">
                    <span>+4.2%</span>
                    <span style="color:#9CA3AF; font-weight:400;">vs last month</span>
                </div>
            </div>

            <div style="background:white; padding:2rem; border-radius:8px; box-shadow:0 1px 3px rgba(0,0,0,.05); border:1px solid #E5E7EB;">
                <div style="display:flex; justify-content:space-between; align-items:start;">
                    <div>
                        <span style="color:#6B6B6B; font-size:.75rem; text-transform:uppercase; letter-spacing:.1em; font-weight:600;">Active Users</span>
                        <h3 style="font-size:1.75rem; margin:.5rem 0; color:#0D0D0D;">{{ $stats['total_users'] }}</h3>
                    </div>
                    <div style="background:rgba(139,92,246,.1); padding:.5rem; border-radius:6px;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#8B5CF6" stroke-width="2"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </div>
                </div>
                <div style="margin-top:1rem; display:flex; align-items:center; gap:.5rem; color:#10B981; font-size:.8rem; font-weight:500;">
                    <span>+18%</span>
                    <span style="color:#9CA3AF; font-weight:400;">new this week</span>
                </div>
            </div>

            <div style="background:white; padding:2rem; border-radius:8px; box-shadow:0 1px 3px rgba(0,0,0,.05); border:1px solid #E5E7EB;">
                <div style="display:flex; justify-content:space-between; align-items:start;">
                    <div>
                        <span style="color:#6B6B6B; font-size:.75rem; text-transform:uppercase; letter-spacing:.1em; font-weight:600;">Catalog Items</span>
                        <h3 style="font-size:1.75rem; margin:.5rem 0; color:#0D0D0D;">{{ $stats['total_products'] }}</h3>
                    </div>
                    <div style="background:rgba(249,115,22,.1); padding:.5rem; border-radius:6px;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#F97316" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                    </div>
                </div>
                <div style="margin-top:1rem; display:flex; align-items:center; gap:.5rem; color:#F59E0B; font-size:.8rem; font-weight:500;">
                    <span>3 low stock</span>
                    <span style="color:#9CA3AF; font-weight:400;">require attention</span>
                </div>
            </div>
        </div>

        <div style="display:grid; grid-template-columns:2fr 1fr; gap:1.5rem;">
            <!-- Recent Orders -->
            <div style="background:white; border-radius:8px; border:1px solid #E5E7EB; box-shadow:0 1px 3px rgba(0,0,0,.05); overflow:hidden;">
                <div style="padding:1.5rem; border-bottom:1px solid #E5E7EB; display:flex; justify-content:space-between; align-items:center;">
                    <h2 style="font-size:1.1rem; margin:0; color:#0D0D0D;">Recent Orders</h2>
                    <a href="{{ route('admin.orders') }}" style="font-size:.8rem; color:#C9A84C; text-decoration:none; font-weight:600;">View All</a>
                </div>
                <div style="overflow-x:auto;">
                    <table style="width:100%; border-collapse:collapse; text-align:left;">
                        <thead>
                            <tr style="background:#F9FAFB; border-bottom:1px solid #E5E7EB;">
                                <th style="padding:1rem 1.5rem; font-size:.75rem; color:#6B6B6B; text-transform:uppercase; letter-spacing:.05em;">Order ID</th>
                                <th style="padding:1rem 1.5rem; font-size:.75rem; color:#6B6B6B; text-transform:uppercase; letter-spacing:.05em;">Customer</th>
                                <th style="padding:1rem 1.5rem; font-size:.75rem; color:#6B6B6B; text-transform:uppercase; letter-spacing:.05em;">Date</th>
                                <th style="padding:1rem 1.5rem; font-size:.75rem; color:#6B6B6B; text-transform:uppercase; letter-spacing:.05em;">Total</th>
                                <th style="padding:1rem 1.5rem; font-size:.75rem; color:#6B6B6B; text-transform:uppercase; letter-spacing:.05em;">Status</th>
                                <th style="padding:1rem 1.5rem; font-size:.75rem; color:#6B6B6B; text-transform:uppercase; letter-spacing:.05em; text-align:right;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recent_orders as $order)
                            <tr style="border-bottom:1px solid #F3F4F6;">
                                <td style="padding:1.25rem 1.5rem; font-size:.875rem; color:#374151; font-weight:500;">#ORD-{{ $order->id }}</td>
                                <td style="padding:1.25rem 1.5rem; font-size:.875rem; color:#374151;">{{ $order->customer->firstName }} {{ $order->customer->lastName }}</td>
                                <td style="padding:1.25rem 1.5rem; font-size:.875rem; color:#6B6B6B;">{{ $order->created_at->format('M d, Y') }}</td>
                                <td style="padding:1.25rem 1.5rem; font-size:.875rem; color:#0D0D0D; font-weight:600;">${{ number_format($order->price * $order->quantity, 2) }}</td>
                                <td style="padding:1.25rem 1.5rem;">
                                    <span style="padding:.25rem .75rem; background:#ECFDF5; color:#059669; border-radius:9999px; font-size:.75rem; font-weight:600;">{{ ucfirst($order->status) }}</span>
                                </td>
                                <td style="padding:1.25rem 1.5rem; text-align:right;">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" style="color:#C9A84C; text-decoration:none; font-size:.8rem; font-weight:600;">View</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" style="padding:3rem 1.5rem; text-align:center; color:#9CA3AF; font-size:.9rem;">No orders yet.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Inventory Watch -->
            <div style="background:white; border-radius:8px; border:1px solid #E5E7EB; box-shadow:0 1px 3px rgba(0,0,0,.05); overflow:hidden;">
                <div style="padding:1.5rem; border-bottom:1px solid #E5E7EB;">
                    <h2 style="font-size:1.1rem; margin:0; color:#0D0D0D;">Inventory Watch</h2>
                </div>
                <div style="padding:1.5rem;">
                    <div style="display:flex; flex-direction:column; gap:1.5rem;">
                        @foreach($top_products as $product)
                        <div style="display:flex; align-items:center; gap:1rem;">
                            <div style="width:48px; height:48px; background:#F9FAFB; border-radius:6px; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                                <img src="{{ $product->images()->where('is_main', true)->first()->image_path ?? '' }}" alt="" style="max-width:100%; max-height:100%; object-fit:contain;">
                            </div>
                            <div style="flex:1;">
                                <h4 style="font-size:.875rem; margin:0; color:#374151; font-weight:600;">{{ $product->model_name }}</h4>
                                <p style="font-size:.75rem; color:#6B6B6B; margin:.2rem 0 0 0;">{{ $product->brand }}</p>
                            </div>
                            <div style="text-align:right;">
                                <div class="{{ $product->stock < 10 ? 'stock-low' : 'stock-normal' }}" style="font-size:.875rem; font-weight:700;">{{ $product->stock }} left</div>
                                <div style="font-size:.7rem; color:#9CA3AF; text-transform:uppercase; letter-spacing:.05em;">Stock</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
