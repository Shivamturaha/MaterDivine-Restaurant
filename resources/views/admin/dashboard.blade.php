@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-lg-3 col-md-6">
        <div class="stat-card purple">
            <div class="stat-icon">
                <i class="fas fa-layer-group"></i>
            </div>
            <h3>{{ $stats['categories'] }}</h3>
            <p>Total Categories</p>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stat-card pink">
            <div class="stat-icon">
                <i class="fas fa-hamburger"></i>
            </div>
            <h3>{{ $stats['menu_items'] }}</h3>
            <p>Menu Items</p>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stat-card blue">
            <div class="stat-icon">
                <i class="fas fa-shopping-bag"></i>
            </div>
            <h3>{{ $stats['orders'] }}</h3>
            <p>Total Orders</p>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stat-card green">
            <div class="stat-icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            <h3>{{ $stats['bookings'] }}</h3>
            <p>Total Bookings</p>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-bolt me-2" style="color: #ffbe33;"></i>Quick Actions</span>
            </div>
            <div class="card-body">
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('admin.menu-items.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Add Menu Item
                    </a>
                    <a href="{{ route('admin.categories.create') }}" class="btn btn-outline-light">
                        <i class="fas fa-plus me-2"></i>Add Category
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-light">
                        <i class="fas fa-eye me-2"></i>View Orders
                    </a>
                    <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-light">
                        <i class="fas fa-calendar me-2"></i>View Bookings
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders & Bookings -->
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-shopping-bag me-2" style="color: #4facfe;"></i>Recent Orders</span>
                @if($stats['pending_orders'] > 0)
                    <span class="badge bg-warning text-dark">{{ $stats['pending_orders'] }} Pending</span>
                @endif
            </div>
            <div class="card-body p-0">
                @if($recent_orders->count())
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recent_orders as $order)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div style="width: 35px; height: 35px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 12px; font-weight: 600;">
                                            {{ substr($order->customer_name, 0, 1) }}
                                        </div>
                                        <span>{{ $order->customer_name }}</span>
                                    </div>
                                </td>
                                <td style="color: #ffbe33; font-weight: 600;">₹{{ number_format($order->total_amount, 2) }}</td>
                                <td>
                                    @php
                                        $colors = ['pending' => 'warning', 'preparing' => 'info', 'ready' => 'primary', 'delivered' => 'success', 'cancelled' => 'danger'];
                                    @endphp
                                    <span class="badge bg-{{ $colors[$order->status] ?? 'secondary' }}">{{ ucfirst($order->status) }}</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="p-3 text-center border-top" style="border-color: rgba(255,255,255,0.05) !important;">
                        <a href="{{ route('admin.orders.index') }}" style="color: #ffbe33; text-decoration: none; font-size: 14px;">
                            View All Orders <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-shopping-bag" style="font-size: 40px; color: #444; margin-bottom: 15px;"></i>
                        <p style="color: #666; margin: 0;">No orders yet</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-calendar-alt me-2" style="color: #43e97b;"></i>Recent Bookings</span>
                @if($stats['pending_bookings'] > 0)
                    <span class="badge bg-warning text-dark">{{ $stats['pending_bookings'] }} Pending</span>
                @endif
            </div>
            <div class="card-body p-0">
                @if($recent_bookings->count())
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Guest</th>
                                <th>Date & Time</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recent_bookings as $booking)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div style="width: 35px; height: 35px; background: linear-gradient(135deg, #43e97b, #38f9d7); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #222; font-size: 12px; font-weight: 600;">
                                            {{ substr($booking->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div>{{ $booking->name }}</div>
                                            <small style="color: #666;">{{ $booking->guests ?? 2 }} guests</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div>{{ $booking->booking_date->format('M d, Y') }}</div>
                                    <small style="color: #666;">{{ $booking->booking_time ?? '7:00 PM' }}</small>
                                </td>
                                <td>
                                    @php
                                        $colors = ['pending' => 'warning', 'confirmed' => 'success', 'cancelled' => 'danger'];
                                    @endphp
                                    <span class="badge bg-{{ $colors[$booking->status] ?? 'secondary' }}">{{ ucfirst($booking->status) }}</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="p-3 text-center border-top" style="border-color: rgba(255,255,255,0.05) !important;">
                        <a href="{{ route('admin.bookings.index') }}" style="color: #ffbe33; text-decoration: none; font-size: 14px;">
                            View All Bookings <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-calendar-alt" style="font-size: 40px; color: #444; margin-bottom: 15px;"></i>
                        <p style="color: #666; margin: 0;">No bookings yet</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
