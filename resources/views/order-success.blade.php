@extends('layouts.app')

@section('title', 'Order Placed - Feane')

@section('body-class', 'class="sub_page"')

@section('content')
@include('partials.header')

<section style="min-height: 100vh; background: linear-gradient(135deg, #1f1f2e 0%, #222831 50%, #1a1a2e 100%); padding: 120px 0 60px; display: flex; align-items: center;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="text-center" style="background: rgba(34, 40, 49, 0.95); border-radius: 25px; padding: 50px; border: 1px solid rgba(255,190,51,0.1);">
                    <div style="width: 100px; height: 100px; background: linear-gradient(135deg, #28a745, #20c997); border-radius: 50%; margin: 0 auto 25px; display: flex; align-items: center; justify-content: center;">
                        <i class="fa fa-check" style="font-size: 45px; color: #fff;"></i>
                    </div>
                    <h2 style="color: #fff; margin-bottom: 10px;">Order Placed!</h2>
                    <p style="color: #888; margin-bottom: 30px;">Thank you for your order. We're preparing your delicious food!</p>
                    
                    <div style="background: rgba(255,255,255,0.03); border-radius: 15px; padding: 25px; margin-bottom: 30px; text-align: left;">
                        <div class="d-flex justify-content-between mb-3">
                            <span style="color: #888;">Order Number</span>
                            <span style="color: #ffbe33; font-weight: 700;">#{{ $order->id }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span style="color: #888;">Total Amount</span>
                            <span style="color: #fff; font-weight: 600;">₹{{ number_format($order->total_amount, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span style="color: #888;">Status</span>
                            <span class="badge" style="background: #ffc10720; color: #ffc107; padding: 5px 15px; border-radius: 10px;">{{ ucfirst($order->status) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span style="color: #888;">Payment Method</span>
                            <span style="color: #fff; font-weight: 600;">
                                @if($order->payment_method === 'cod')
                                    <i class="fa fa-money mr-1" style="color: #28a745;"></i>Cash on Delivery
                                @else
                                    @if($order->online_payment_type === 'upi')
                                        <i class="fa fa-mobile mr-1" style="color: #007bff;"></i>UPI
                                    @elseif($order->online_payment_type === 'card')
                                        <i class="fa fa-credit-card mr-1" style="color: #007bff;"></i>Card
                                    @elseif($order->online_payment_type === 'netbanking')
                                        <i class="fa fa-university mr-1" style="color: #007bff;"></i>Net Banking
                                    @else
                                        <i class="fa fa-credit-card mr-1" style="color: #007bff;"></i>Online Payment
                                    @endif
                                @endif
                            </span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span style="color: #888;">Delivery To</span>
                            <span style="color: #fff; text-align: right; max-width: 200px;">{{ $order->customer_address }}</span>
                        </div>
                    </div>
                    
                    @if($order->payment_method === 'online')
                    <div style="background: {{ $order->payment_status === 'paid' ? 'rgba(40,167,69,0.1)' : 'rgba(0,123,255,0.1)' }}; border: 1px solid {{ $order->payment_status === 'paid' ? '#28a745' : '#007bff' }}; border-radius: 12px; padding: 20px; margin-bottom: 30px;">
                        <div class="d-flex align-items-center mb-3">
                            <div style="width: 50px; height: 50px; background: linear-gradient(135deg, {{ $order->payment_status === 'paid' ? '#28a745, #20c997' : '#007bff, #6610f2' }}); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                                @if($order->payment_status === 'paid')
                                    <i class="fa fa-check" style="font-size: 22px; color: #fff;"></i>
                                @else
                                    <i class="fa fa-credit-card" style="font-size: 20px; color: #fff;"></i>
                                @endif
                            </div>
                            <div>
                                <h6 style="color: #fff; margin: 0;">
                                    @if($order->payment_status === 'paid')
                                        Payment Successful
                                    @elseif($order->payment_status === 'pending_verification')
                                        Payment Received
                                    @elseif($order->payment_status === 'failed')
                                        Payment Failed
                                    @else
                                        Payment Pending
                                    @endif
                                </h6>
                                <small style="color: #888;">
                                    @if($order->razorpay_payment_id)
                                        Transaction ID: {{ $order->razorpay_payment_id }}
                                    @else
                                        Razorpay Payment
                                    @endif
                                </small>
                            </div>
                        </div>
                        @if($order->payment_status === 'paid')
                        <div style="background: rgba(40,167,69,0.2); border-radius: 8px; padding: 12px;">
                            <p style="color: #28a745; margin: 0; font-size: 13px;">
                                <i class="fa fa-check-circle mr-2"></i>Your payment of ₹{{ number_format($order->total_amount, 2) }} has been received successfully!
                            </p>
                        </div>
                        @elseif($order->payment_status === 'pending_verification')
                        <div style="background: rgba(255,193,7,0.1); border-radius: 8px; padding: 12px;">
                            <p style="color: #ffc107; margin: 0; font-size: 13px;">
                                <i class="fa fa-clock-o mr-2"></i>Payment received. Verification in progress...
                            </p>
                        </div>
                        @elseif($order->payment_status === 'failed')
                        <div style="background: rgba(220,53,69,0.1); border-radius: 8px; padding: 12px;">
                            <p style="color: #dc3545; margin: 0; font-size: 13px;">
                                <i class="fa fa-times-circle mr-2"></i>Payment failed. Please contact support or try again.
                            </p>
                        </div>
                        @else
                        <div style="background: rgba(255,193,7,0.1); border-radius: 8px; padding: 12px;">
                            <p style="color: #ffc107; margin: 0; font-size: 13px;">
                                <i class="fa fa-clock-o mr-2"></i>Awaiting payment confirmation...
                            </p>
                        </div>
                        @endif
                    </div>
                    @endif
                    
                    <div class="d-flex justify-content-center gap-3">
                        <a href="{{ route('menu') }}" style="background: transparent; border: 2px solid #ffbe33; color: #ffbe33; border-radius: 12px; padding: 12px 25px; text-decoration: none; font-weight: 600;">
                            Order More
                        </a>
                        <a href="{{ route('home') }}" style="background: linear-gradient(135deg, #ffbe33, #ff9500); color: #222; border-radius: 12px; padding: 12px 25px; text-decoration: none; font-weight: 600;">
                            Back to Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
