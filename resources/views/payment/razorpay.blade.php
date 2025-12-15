@extends('layouts.app')

@section('title', 'Payment - Feane')

@section('body-class', 'class="sub_page"')

@section('content')
@include('partials.header')

<section style="min-height: 100vh; background: linear-gradient(135deg, #1f1f2e 0%, #222831 50%, #1a1a2e 100%); padding: 120px 0 60px; display: flex; align-items: center;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5">
                <div style="background: rgba(34, 40, 49, 0.95); border-radius: 25px; padding: 40px; border: 1px solid rgba(255,190,51,0.1);">
                    <!-- Order Summary -->
                    <div class="text-center mb-4">
                        <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #007bff, #6610f2); border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center;">
                            <i class="fa fa-credit-card" style="font-size: 28px; color: #fff;"></i>
                        </div>
                        <h3 style="color: #fff; margin-bottom: 5px;">Complete Payment</h3>
                        <p style="color: #888; margin: 0;">Order #{{ $order->id }}</p>
                    </div>
                    
                    <div style="background: rgba(255,255,255,0.03); border-radius: 15px; padding: 20px; margin-bottom: 25px;">
                        <div class="d-flex justify-content-between mb-2">
                            <span style="color: #888;">Order Total</span>
                            <span style="color: #ffbe33; font-size: 24px; font-weight: 700;">₹{{ number_format($order->total_amount, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span style="color: #888;">Delivery To</span>
                            <span style="color: #fff; text-align: right; max-width: 180px; font-size: 13px;">{{ Str::limit($order->customer_address, 40) }}</span>
                        </div>
                    </div>
                    
                    <!-- Payment Button -->
                    <button id="payNowBtn" style="width: 100%; background: linear-gradient(135deg, #ffbe33, #ff9500); border: none; border-radius: 12px; padding: 18px; color: #222; font-weight: 700; font-size: 18px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 10px;">
                        <i class="fa fa-lock"></i> Pay ₹{{ number_format($order->total_amount, 2) }}
                    </button>
                    
                    <div class="text-center mt-4">
                        <img src="https://razorpay.com/assets/razorpay-logo.svg" style="height: 25px; filter: brightness(0) invert(1); opacity: 0.5;">
                        <p style="color: #666; font-size: 11px; margin: 10px 0 0;">Secured by Razorpay</p>
                    </div>
                    
                    <div style="margin-top: 20px; padding: 15px; background: rgba(40,167,69,0.1); border-radius: 10px; border: 1px solid rgba(40,167,69,0.3);">
                        <div class="d-flex align-items-center">
                            <i class="fa fa-shield" style="color: #28a745; font-size: 18px; margin-right: 12px;"></i>
                            <small style="color: #888;">Your payment is 100% secure. We don't store your card details.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Razorpay Script -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
document.getElementById('payNowBtn').addEventListener('click', function() {
    var btn = this;
    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Processing...';
    
    // Create Razorpay order
    fetch('{{ route("payment.razorpay.create", $order->id) }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.error) {
            alert('Error creating order. Please try again.');
            btn.disabled = false;
            btn.innerHTML = '<i class="fa fa-lock"></i> Pay ₹{{ number_format($order->total_amount, 2) }}';
            return;
        }
        
        var options = {
            key: '{{ config("razorpay.key_id") }}',
            amount: data.amount,
            currency: 'INR',
            name: 'Feane Restaurant',
            description: 'Order #{{ $order->id }}',
            order_id: data.id,
            handler: function(response) {
                // Verify payment
                var form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("payment.razorpay.verify", $order->id) }}';
                
                var csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = '_token';
                csrf.value = '{{ csrf_token() }}';
                form.appendChild(csrf);
                
                var paymentId = document.createElement('input');
                paymentId.type = 'hidden';
                paymentId.name = 'razorpay_payment_id';
                paymentId.value = response.razorpay_payment_id;
                form.appendChild(paymentId);
                
                var orderId = document.createElement('input');
                orderId.type = 'hidden';
                orderId.name = 'razorpay_order_id';
                orderId.value = response.razorpay_order_id;
                form.appendChild(orderId);
                
                var signature = document.createElement('input');
                signature.type = 'hidden';
                signature.name = 'razorpay_signature';
                signature.value = response.razorpay_signature;
                form.appendChild(signature);
                
                document.body.appendChild(form);
                form.submit();
            },
            prefill: {
                name: '{{ $order->customer_name }}',
                email: '{{ $order->customer_email }}',
                contact: '{{ $order->customer_phone }}'
            },
            theme: {
                color: '#ffbe33'
            },
            modal: {
                ondismiss: function() {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fa fa-lock"></i> Pay ₹{{ number_format($order->total_amount, 2) }}';
                }
            }
        };
        
        var rzp = new Razorpay(options);
        rzp.open();
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Something went wrong. Please try again.');
        btn.disabled = false;
        btn.innerHTML = '<i class="fa fa-lock"></i> Pay ₹{{ number_format($order->total_amount, 2) }}';
    });
});
</script>
@endsection
