@extends('admin.layouts.app')

@section('title', 'Orders')
@section('page-title', 'Orders')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-shopping-bag me-2" style="color: #ffbe33;"></i>All Orders</span>
        <span class="badge bg-warning text-dark">{{ $orders->where('status', 'pending')->count() }} Pending</span>
    </div>
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Customer</th>
                    <th>Amount</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td><span style="color: #ffbe33; font-weight: 600;">#{{ $order->id }}</span></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #4facfe, #00f2fe); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 600;">
                                {{ substr($order->customer_name, 0, 1) }}
                            </div>
                            <div>
                                <div style="font-weight: 500;">{{ $order->customer_name }}</div>
                                <small style="color: #666;">{{ $order->customer_phone }}</small>
                            </div>
                        </div>
                    </td>
                    <td><span style="color: #43e97b; font-weight: 700;">₹{{ number_format($order->total_amount, 2) }}</span></td>
                    <td>
                        @if($order->payment_method == 'cod')
                            <span class="badge" style="background: rgba(40,167,69,0.15); color: #28a745; padding: 6px 12px; border-radius: 6px; font-weight: 500;">
                                <i class="fas fa-money-bill-wave me-1"></i>COD
                            </span>
                        @else
                            <span class="badge" style="background: rgba(79,172,254,0.15); color: #4facfe; padding: 6px 12px; border-radius: 6px; font-weight: 500;">
                                <i class="fas fa-credit-card me-1"></i>Online
                            </span>
                            @if($order->payment_status == 'paid')
                                <span class="badge ms-1" style="background: rgba(40,167,69,0.15); color: #28a745; padding: 4px 8px; border-radius: 4px; font-size: 10px;">
                                    <i class="fas fa-check"></i> Paid
                                </span>
                            @elseif($order->payment_status == 'failed')
                                <span class="badge ms-1" style="background: rgba(220,53,69,0.15); color: #dc3545; padding: 4px 8px; border-radius: 4px; font-size: 10px;">
                                    <i class="fas fa-times"></i> Failed
                                </span>
                            @else
                                <span class="badge ms-1" style="background: rgba(255,193,7,0.15); color: #ffc107; padding: 4px 8px; border-radius: 4px; font-size: 10px;">
                                    <i class="fas fa-clock"></i> Pending
                                </span>
                            @endif
                        @endif
                    </td>
                    <td>
                        @php
                            $statusConfig = [
                                'pending' => ['bg' => 'rgba(255,193,7,0.15)', 'color' => '#ffc107', 'icon' => 'clock'],
                                'processing' => ['bg' => 'rgba(23,162,184,0.15)', 'color' => '#17a2b8', 'icon' => 'sync'],
                                'completed' => ['bg' => 'rgba(40,167,69,0.15)', 'color' => '#28a745', 'icon' => 'check-circle'],
                                'delivered' => ['bg' => 'rgba(79,172,254,0.15)', 'color' => '#4facfe', 'icon' => 'truck'],
                                'cancelled' => ['bg' => 'rgba(220,53,69,0.15)', 'color' => '#dc3545', 'icon' => 'times-circle']
                            ];
                            $currentStatus = $statusConfig[$order->status] ?? $statusConfig['pending'];
                        @endphp
                        <div class="dropdown">
                            <button class="btn btn-sm dropdown-toggle status-badge" type="button" data-bs-toggle="dropdown" 
                                    style="background: {{ $currentStatus['bg'] }}; color: {{ $currentStatus['color'] }}; border: 1px solid {{ $currentStatus['color'] }}30; border-radius: 20px; padding: 6px 15px; font-weight: 600; font-size: 12px;">
                                <i class="fas fa-{{ $currentStatus['icon'] }} me-1"></i>{{ ucfirst($order->status) }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-dark" style="background: #1a1a2e; border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 8px; min-width: 160px;">
                                @foreach(['pending', 'processing', 'completed', 'delivered', 'cancelled'] as $status)
                                    <li>
                                        <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="{{ $status }}">
                                            <button type="submit" class="dropdown-item d-flex align-items-center {{ $order->status == $status ? 'active' : '' }}" 
                                                    style="border-radius: 8px; padding: 10px 12px; color: {{ $statusConfig[$status]['color'] }}; {{ $order->status == $status ? 'background: ' . $statusConfig[$status]['bg'] . ';' : '' }}">
                                                <i class="fas fa-{{ $statusConfig[$status]['icon'] }} me-2"></i>
                                                {{ ucfirst($status) }}
                                                @if($order->status == $status)
                                                    <i class="fas fa-check ms-auto"></i>
                                                @endif
                                            </button>
                                        </form>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </td>
                    <td style="color: #888;">{{ $order->created_at->format('M d, Y') }}</td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm" style="background: rgba(79,172,254,0.1); color: #4facfe; border-radius: 8px;">
                                <i class="fas fa-eye"></i>
                            </a>
                            <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this order?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm" style="background: rgba(220,53,69,0.1); color: #dc3545; border-radius: 8px;">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5">
                        <i class="fas fa-shopping-bag" style="font-size: 40px; color: #444; margin-bottom: 15px;"></i>
                        <p style="color: #666; margin: 0;">No orders yet</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@if($orders->hasPages())
<div class="d-flex justify-content-between align-items-center mt-4">
    <div style="color: #888; font-size: 14px;">
        Showing {{ $orders->firstItem() }} to {{ $orders->lastItem() }} of {{ $orders->total() }} orders
    </div>
    <nav>
        <ul class="pagination mb-0">
            {{-- Previous Page Link --}}
            @if ($orders->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link" style="background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1); color: #555;">&laquo;</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $orders->previousPageUrl() }}" style="background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1); color: #fff;">&laquo;</a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($orders->getUrlRange(1, $orders->lastPage()) as $page => $url)
                @if ($page == $orders->currentPage())
                    <li class="page-item active">
                        <span class="page-link" style="background: linear-gradient(135deg, #ffbe33, #ff9500); border-color: #ffbe33; color: #222; font-weight: 600;">{{ $page }}</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $url }}" style="background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1); color: #fff;">{{ $page }}</a>
                    </li>
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($orders->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $orders->nextPageUrl() }}" style="background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1); color: #fff;">&raquo;</a>
                </li>
            @else
                <li class="page-item disabled">
                    <span class="page-link" style="background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1); color: #555;">&raquo;</span>
                </li>
            @endif
        </ul>
    </nav>
</div>
@endif

<style>
.pagination .page-link:hover {
    background: rgba(255,190,51,0.2) !important;
    border-color: #ffbe33 !important;
    color: #ffbe33 !important;
}
.status-badge {
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}
.status-badge:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
}
.status-badge::after {
    margin-left: 8px !important;
}
.dropdown-menu-dark .dropdown-item {
    transition: all 0.2s ease;
}
.dropdown-menu-dark .dropdown-item:hover {
    background: rgba(255,255,255,0.1) !important;
    transform: translateX(5px);
}
.dropdown-menu-dark .dropdown-item.active {
    font-weight: 600;
}
</style>
@endsection
