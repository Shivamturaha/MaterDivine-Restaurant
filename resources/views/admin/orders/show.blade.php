@extends('admin.layouts.app')

@section('title', 'Order Details')
@section('page-title', 'Order #' . $order->id)

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-shopping-bag me-2" style="color: #ffbe33;"></i>Order Items</span>
                @php
                    $colors = ['pending' => 'warning', 'processing' => 'info', 'completed' => 'success', 'delivered' => 'success', 'cancelled' => 'danger'];
                @endphp
                <span class="badge bg-{{ $colors[$order->status] ?? 'secondary' }}">{{ ucfirst($order->status) }}</span>
            </div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Qty</th>
                            <th>Price</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #ffbe33, #ff9500); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-utensils" style="color: #222;"></i>
                                    </div>
                                    <span>{{ $item['name'] ?? 'N/A' }}</span>
                                </div>
                            </td>
                            <td><span style="background: rgba(255,255,255,0.05); padding: 5px 12px; border-radius: 8px;">{{ $item['quantity'] ?? 1 }}</span></td>
                            <td style="color: #888;">₹{{ number_format($item['price'] ?? 0, 2) }}</td>
                            <td style="color: #ffbe33; font-weight: 600;">₹{{ number_format(($item['price'] ?? 0) * ($item['quantity'] ?? 1), 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="p-3 d-flex justify-content-end" style="border-top: 2px solid rgba(255,190,51,0.2);">
                    <span style="color: #888; margin-right: 20px;">Total Amount:</span>
                    <span style="color: #ffbe33; font-size: 24px; font-weight: 700;">₹{{ number_format($order->total_amount, 2) }}</span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-user me-2" style="color: #ffbe33;"></i>Customer Info
            </div>
            <div class="card-body">
                <div style="background: rgba(255,255,255,0.03); border-radius: 12px; padding: 20px;">
                    <p style="color: #fff; margin: 0 0 15px;"><i class="fas fa-user me-2" style="color: #666;"></i>{{ $order->customer_name }}</p>
                    <p style="color: #fff; margin: 0 0 15px;"><i class="fas fa-phone me-2" style="color: #666;"></i>{{ $order->customer_phone }}</p>
                    <p style="color: #fff; margin: 0 0 15px;"><i class="fas fa-envelope me-2" style="color: #666;"></i>{{ $order->customer_email ?? 'N/A' }}</p>
                    <p style="color: #fff; margin: 0;"><i class="fas fa-map-marker-alt me-2" style="color: #666;"></i>{{ $order->customer_address ?? 'N/A' }}</p>
                </div>
            </div>
        </div>
        
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-cog me-2" style="color: #ffbe33;"></i>Update Status
            </div>
            <div class="card-body">
                <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                    @csrf @method('PATCH')
                    <select name="status" class="form-select mb-3">
                        @foreach(['pending', 'processing', 'completed', 'delivered', 'cancelled'] as $status)
                            <option value="{{ $status }}" {{ $order->status == $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-save me-2"></i>Update Status
                    </button>
                </form>
            </div>
        </div>
        
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-credit-card me-2" style="color: #ffbe33;"></i>Payment Info
            </div>
            <div class="card-body">
                <div style="background: rgba(255,255,255,0.03); border-radius: 12px; padding: 20px;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span style="color: #888;">Payment Method</span>
                        @if($order->payment_method == 'cod')
                            <span class="badge" style="background: rgba(40,167,69,0.15); color: #28a745; padding: 8px 15px; border-radius: 8px; font-weight: 600;">
                                <i class="fas fa-money-bill-wave me-1"></i>Cash on Delivery
                            </span>
                        @else
                            <span class="badge" style="background: rgba(79,172,254,0.15); color: #4facfe; padding: 8px 15px; border-radius: 8px; font-weight: 600;">
                                <i class="fas fa-credit-card me-1"></i>Online Payment
                            </span>
                        @endif
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span style="color: #888;">Payment Status</span>
                        @if($order->payment_status == 'paid')
                            <span class="badge" style="background: rgba(40,167,69,0.15); color: #28a745; padding: 6px 12px; border-radius: 6px;">
                                <i class="fas fa-check-circle me-1"></i>Paid
                            </span>
                        @elseif($order->payment_status == 'failed')
                            <span class="badge" style="background: rgba(220,53,69,0.15); color: #dc3545; padding: 6px 12px; border-radius: 6px;">
                                <i class="fas fa-times-circle me-1"></i>Failed
                            </span>
                        @elseif($order->payment_status == 'pending_verification')
                            <span class="badge" style="background: rgba(255,193,7,0.15); color: #ffc107; padding: 6px 12px; border-radius: 6px;">
                                <i class="fas fa-clock me-1"></i>Verifying
                            </span>
                        @else
                            <span class="badge" style="background: rgba(255,193,7,0.15); color: #ffc107; padding: 6px 12px; border-radius: 6px;">
                                <i class="fas fa-clock me-1"></i>Pending
                            </span>
                        @endif
                    </div>
                    
                    @if($order->payment_method == 'online')
                        @if($order->razorpay_order_id)
                        <div class="mb-2" style="border-top: 1px solid rgba(255,255,255,0.05); padding-top: 15px;">
                            <small style="color: #666;">Razorpay Order ID</small>
                            <p style="color: #fff; margin: 5px 0 0; font-family: monospace; font-size: 12px;">{{ $order->razorpay_order_id }}</p>
                        </div>
                        @endif
                        @if($order->razorpay_payment_id)
                        <div class="mb-0">
                            <small style="color: #666;">Razorpay Payment ID</small>
                            <p style="color: #28a745; margin: 5px 0 0; font-family: monospace; font-size: 12px;">{{ $order->razorpay_payment_id }}</p>
                        </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <i class="fas fa-info-circle me-2" style="color: #ffbe33;"></i>Order Info
            </div>
            <div class="card-body">
                <p style="color: #888; margin: 0 0 10px; font-size: 13px;">
                    <strong style="color: #fff;">Order Date:</strong><br>
                    {{ $order->created_at->format('M d, Y h:i A') }}
                </p>
                @if($order->notes)
                <p style="color: #888; margin: 0; font-size: 13px;">
                    <strong style="color: #fff;">Notes:</strong><br>
                    {{ $order->notes }}
                </p>
                @endif
            </div>
        </div>
    </div>
</div>

<a href="{{ route('admin.orders.index') }}" class="btn btn-outline-light mt-3">
    <i class="fas fa-arrow-left me-2"></i>Back to Orders
</a>
@endsection
