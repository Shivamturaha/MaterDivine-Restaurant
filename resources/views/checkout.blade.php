@extends('layouts.app')

@section('title', 'Checkout - Feane')

@section('body-class', 'class="sub_page"')

@section('content')
@include('partials.header')

<section class="checkout_section" style="min-height: 100vh; background: linear-gradient(135deg, #1f1f2e 0%, #222831 50%, #1a1a2e 100%); padding: 120px 0 60px;">
    <div class="container">
        <div class="heading_container heading_center mb-5">
            <h2 style="color: #fff;">Checkout</h2>
        </div>

        @if(session('error'))
            <div class="alert" style="background: rgba(220,53,69,0.2); border: 1px solid #dc3545; color: #dc3545; border-radius: 10px; padding: 15px; margin-bottom: 20px;">
                {{ session('error') }}
            </div>
        @endif

        <div class="row">
            <!-- Order Summary -->
            <div class="col-lg-5 mb-4">
                <div class="card" style="background: rgba(34, 40, 49, 0.95); border-radius: 20px; border: 1px solid rgba(255,190,51,0.1);">
                    <div class="card-header" style="background: transparent; border-bottom: 1px solid rgba(255,255,255,0.1); padding: 20px;">
                        <h5 style="color: #ffbe33; margin: 0;"><i class="fa fa-shopping-bag mr-2"></i>Order Summary</h5>
                    </div>
                    <div class="card-body" style="padding: 20px;">
                        @foreach($cartItems as $item)
                        <div class="d-flex align-items-center mb-3 pb-3" style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                            @if($item['menuItem']->image)
                                <img src="{{ asset('storage/' . $item['menuItem']->image) }}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 10px; margin-right: 15px;">
                            @else
                                <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #ffbe33, #ff9500); border-radius: 10px; margin-right: 15px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fa fa-cutlery" style="color: #222;"></i>
                                </div>
                            @endif
                            <div style="flex: 1;">
                                <h6 style="color: #fff; margin: 0;">{{ $item['menuItem']->name }}</h6>
                                <small style="color: #888;">Qty: {{ $item['quantity'] }}</small>
                            </div>
                            <span style="color: #ffbe33; font-weight: 600;">₹{{ number_format($item['subtotal'], 2) }}</span>
                        </div>
                        @endforeach
                        
                        <div class="d-flex justify-content-between mt-3 pt-3" style="border-top: 2px solid rgba(255,190,51,0.2);">
                            <span style="color: #fff; font-size: 18px; font-weight: 600;">Total</span>
                            <span style="color: #ffbe33; font-size: 24px; font-weight: 700;">₹{{ number_format($total, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Delivery Details -->
            <div class="col-lg-7">
                <div class="card" style="background: rgba(34, 40, 49, 0.95); border-radius: 20px; border: 1px solid rgba(255,190,51,0.1);">
                    <div class="card-header" style="background: transparent; border-bottom: 1px solid rgba(255,255,255,0.1); padding: 20px;">
                        <h5 style="color: #ffbe33; margin: 0;"><i class="fa fa-truck mr-2"></i>Delivery Details</h5>
                    </div>
                    <div class="card-body" style="padding: 25px;">
                        <form action="{{ route('checkout.place') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label style="color: #aaa; font-size: 13px; margin-bottom: 8px;">Full Name *</label>
                                    <input type="text" name="customer_name" class="form-control" required
                                           value="{{ $user->name ?? old('customer_name') }}"
                                           style="background: rgba(255,255,255,0.05); border: 2px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 15px; color: #fff;">
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label style="color: #aaa; font-size: 13px; margin-bottom: 8px;">Phone Number *</label>
                                    <input type="text" name="customer_phone" class="form-control" required
                                           value="{{ $user->phone ?? old('customer_phone') }}"
                                           style="background: rgba(255,255,255,0.05); border: 2px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 15px; color: #fff;">
                                </div>
                            </div>
                            <div class="mb-4">
                                <label style="color: #aaa; font-size: 13px; margin-bottom: 8px;">Email (Optional)</label>
                                <input type="email" name="customer_email" class="form-control"
                                       value="{{ $user->email ?? old('customer_email') }}"
                                       style="background: rgba(255,255,255,0.05); border: 2px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 15px; color: #fff;">
                            </div>
                            <div class="mb-4">
                                <label style="color: #aaa; font-size: 13px; margin-bottom: 8px;">Delivery Address *</label>
                                
                                @if(isset($addresses) && $addresses->count() > 0)
                                    <!-- Saved Addresses -->
                                    <div class="mb-3">
                                        <div class="row" style="gap: 10px 0;">
                                            @foreach($addresses as $address)
                                                <div class="col-md-6">
                                                    <label style="cursor: pointer; display: block;">
                                                        <input type="radio" name="saved_address" value="{{ $address->id }}" 
                                                               data-address="{{ $address->address }}"
                                                               {{ $address->is_default ? 'checked' : '' }}
                                                               style="display: none;" class="address-radio">
                                                        <div class="saved-address-card" style="background: {{ $address->is_default ? 'rgba(255,190,51,0.1)' : 'rgba(255,255,255,0.03)' }}; border: 2px solid {{ $address->is_default ? '#ffbe33' : 'rgba(255,255,255,0.1)' }}; border-radius: 12px; padding: 15px; transition: all 0.3s;">
                                                            <div class="d-flex align-items-center mb-2">
                                                                <i class="fa fa-{{ $address->type == 'home' ? 'home' : ($address->type == 'office' ? 'building' : 'map-marker') }}" 
                                                                   style="color: #ffbe33; margin-right: 10px;"></i>
                                                                <strong style="color: #fff;">{{ ucfirst($address->type) }}</strong>
                                                                @if($address->is_default)
                                                                    <span style="background: #28a745; color: #fff; font-size: 10px; padding: 2px 8px; border-radius: 10px; margin-left: auto;">Default</span>
                                                                @endif
                                                            </div>
                                                            <p style="color: #aaa; margin: 0; font-size: 13px; line-height: 1.4;">{{ Str::limit($address->address, 60) }}</p>
                                                        </div>
                                                    </label>
                                                </div>
                                            @endforeach
                                            <div class="col-md-6">
                                                <label style="cursor: pointer; display: block;">
                                                    <input type="radio" name="saved_address" value="new" style="display: none;" class="address-radio">
                                                    <div class="saved-address-card" style="background: rgba(255,255,255,0.03); border: 2px dashed rgba(255,255,255,0.2); border-radius: 12px; padding: 15px; transition: all 0.3s; text-align: center; min-height: 80px; display: flex; align-items: center; justify-content: center;">
                                                        <div>
                                                            <i class="fa fa-plus" style="color: #888; font-size: 20px;"></i>
                                                            <p style="color: #888; margin: 5px 0 0; font-size: 13px;">New Address</p>
                                                        </div>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                
                                <textarea name="customer_address" id="addressTextarea" class="form-control" rows="3" required
                                          placeholder="Enter your complete delivery address"
                                          style="background: rgba(255,255,255,0.05); border: 2px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 15px; color: #fff; resize: none; {{ isset($defaultAddress) && $defaultAddress ? 'display: none;' : '' }}">{{ $defaultAddress->address ?? old('customer_address') }}</textarea>
                                
                                <input type="hidden" name="selected_address_id" id="selectedAddressId" value="{{ $defaultAddress->id ?? '' }}">
                            </div>
                            <div class="mb-4">
                                <label style="color: #aaa; font-size: 13px; margin-bottom: 8px;">Special Instructions (Optional)</label>
                                <textarea name="notes" class="form-control" rows="2"
                                          placeholder="Any special requests or instructions"
                                          style="background: rgba(255,255,255,0.05); border: 2px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 15px; color: #fff; resize: none;">{{ old('notes') }}</textarea>
                            </div>
                            
                            <!-- Payment Method -->
                            <div class="mb-4">
                                <label style="color: #ffbe33; font-size: 15px; margin-bottom: 15px; display: block; font-weight: 600;">
                                    <i class="fa fa-credit-card mr-2"></i>Payment Method *
                                </label>
                                <div class="row" style="gap: 15px 0;">
                                    <div class="col-md-6">
                                        <label style="cursor: pointer; display: block;">
                                            <input type="radio" name="payment_method" value="cod" checked style="display: none;" class="payment-radio">
                                            <div class="payment-card" style="background: rgba(255,190,51,0.1); border: 2px solid #ffbe33; border-radius: 12px; padding: 20px; transition: all 0.3s;">
                                                <div class="d-flex align-items-center">
                                                    <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #28a745, #20c997); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                                                        <i class="fa fa-money" style="font-size: 22px; color: #fff;"></i>
                                                    </div>
                                                    <div>
                                                        <h6 style="color: #fff; margin: 0; font-weight: 600;">Cash on Delivery</h6>
                                                        <small style="color: #888;">Pay when you receive</small>
                                                    </div>
                                                    <i class="fa fa-check-circle ml-auto" style="color: #ffbe33; font-size: 20px;"></i>
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                    <div class="col-md-6">
                                        <label style="cursor: pointer; display: block;">
                                            <input type="radio" name="payment_method" value="online" style="display: none;" class="payment-radio">
                                            <div class="payment-card" style="background: rgba(255,255,255,0.03); border: 2px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 20px; transition: all 0.3s;">
                                                <div class="d-flex align-items-center">
                                                    <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #007bff, #6610f2); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                                                        <i class="fa fa-credit-card" style="font-size: 20px; color: #fff;"></i>
                                                    </div>
                                                    <div>
                                                        <h6 style="color: #fff; margin: 0; font-weight: 600;">Online Payment</h6>
                                                        <small style="color: #888;">UPI / Card / Net Banking</small>
                                                    </div>
                                                    <i class="fa fa-circle-o ml-auto payment-check" style="color: #666; font-size: 20px;"></i>
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                                
                                <!-- Login warning for guests -->
                                @guest
                                <div id="onlinePaymentOptions" style="display: none; margin-top: 15px;">
                                    <div style="background: rgba(255,193,7,0.1); border: 1px solid #ffc107; border-radius: 10px; padding: 15px;">
                                        <p style="color: #ffc107; margin: 0; font-size: 13px;">
                                            <i class="fa fa-info-circle mr-2"></i>Please <a href="{{ route('login') }}" style="color: #ffbe33; text-decoration: underline;">login</a> to use online payment.
                                        </p>
                                    </div>
                                </div>
                                @endguest
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <a href="{{ route('menu') }}" style="color: #888; text-decoration: none;">
                                    <i class="fa fa-arrow-left mr-2"></i>Continue Shopping
                                </a>
                                <button type="submit" id="placeOrderBtn" style="background: linear-gradient(135deg, #ffbe33, #ff9500); border: none; border-radius: 12px; padding: 15px 40px; color: #222; font-weight: 700; font-size: 16px; cursor: pointer;">
                                    Place Order <i class="fa fa-check ml-2"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@push('styles')
<style>
    .checkout_section input:focus,
    .checkout_section textarea:focus,
    .checkout_section select:focus {
        border-color: #ffbe33 !important;
        box-shadow: 0 0 20px rgba(255,190,51,0.15) !important;
        outline: none;
    }
    .checkout_section input::placeholder,
    .checkout_section textarea::placeholder {
        color: #555;
    }
    .saved-address-card:hover {
        border-color: #ffbe33 !important;
        background: rgba(255,190,51,0.1) !important;
    }
    .address-radio:checked + .saved-address-card {
        border-color: #ffbe33 !important;
        background: rgba(255,190,51,0.1) !important;
    }
    .payment-card:hover {
        border-color: #ffbe33 !important;
        background: rgba(255,190,51,0.1) !important;
    }
    .payment-radio:checked + .payment-card {
        border-color: #ffbe33 !important;
        background: rgba(255,190,51,0.1) !important;
    }
    .payment-radio:checked + .payment-card .payment-check {
        color: #ffbe33 !important;
    }
    .payment-radio:checked + .payment-card .payment-check:before {
        content: "\f058" !important;
    }
</style>
@endpush

@push('scripts')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
$(function() {
    // Handle address selection
    $('.address-radio').on('change', function() {
        var value = $(this).val();
        var textarea = $('#addressTextarea');
        var hiddenInput = $('#selectedAddressId');
        
        if (value === 'new') {
            textarea.val('').show().prop('required', true).focus();
            hiddenInput.val('');
        } else {
            var address = $(this).data('address');
            textarea.val(address).hide();
            hiddenInput.val(value);
        }
    });
    
    // Handle payment method selection
    $('.payment-radio').on('change', function() {
        var value = $(this).val();
        // Update check icons
        $('.payment-card .fa-check-circle').removeClass('fa-check-circle').addClass('fa-circle-o').css('color', '#666');
        $(this).next('.payment-card').find('.fa-circle-o').removeClass('fa-circle-o').addClass('fa-check-circle').css('color', '#ffbe33');
        
        // Show/hide online payment options
        if (value === 'online') {
            $('#onlinePaymentOptions').slideDown();
        } else {
            $('#onlinePaymentOptions').slideUp();
        }
    });
    
    // Store order ID globally for redirect
    var currentOrderId = null;
    
    // Handle form submission for online payment
    $('form').on('submit', function(e) {
        var paymentMethod = $('input[name="payment_method"]:checked').val();
        console.log('Payment method:', paymentMethod);
        
        if (paymentMethod === 'online') {
            @guest
            e.preventDefault();
            alert('Please login to use online payment. You can also use Cash on Delivery.');
            window.location.href = '{{ route("login") }}?redirect=' + encodeURIComponent(window.location.href);
            return false;
            @endguest
            
            e.preventDefault();
            
            var btn = $('#placeOrderBtn');
            var originalText = btn.html();
            btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Processing...');
            
            // Get form data
            var formData = $(this).serialize();
            console.log('Form data:', formData);
            
            // First create order via AJAX
            $.ajax({
                url: '{{ route("checkout.place") }}',
                method: 'POST',
                data: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function(response) {
                    console.log('Order response:', response);
                    if (response.success && response.order_id) {
                        currentOrderId = response.order_id;
                        
                        // Create Razorpay order
                        console.log('Creating Razorpay order for:', response.order_id);
                        $.ajax({
                            url: '/payment/razorpay/' + response.order_id + '/create-order',
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            success: function(razorpayData) {
                                console.log('Razorpay order:', razorpayData);
                                if (razorpayData.error) {
                                    alert('Error creating payment: ' + razorpayData.error);
                                    btn.prop('disabled', false).html(originalText);
                                    return;
                                }
                                
                                // Open Razorpay popup
                                var options = {
                                    key: '{{ config("razorpay.key_id") }}',
                                    amount: razorpayData.amount,
                                    currency: 'INR',
                                    name: 'Feane Restaurant',
                                    description: 'Order #' + currentOrderId,
                                    order_id: razorpayData.id,
                                    handler: function(paymentResponse) {
                                        console.log('Payment successful! Response:', paymentResponse);
                                        
                                        // Show processing message
                                        btn.html('<i class="fa fa-spinner fa-spin"></i> Verifying Payment...');
                                        
                                        // Verify payment with retry logic
                                        verifyPayment(currentOrderId, paymentResponse, btn, originalText, 0);
                                    },
                                    prefill: {
                                        name: $('input[name="customer_name"]').val(),
                                        email: $('input[name="customer_email"]').val() || '',
                                        contact: $('input[name="customer_phone"]').val()
                                    },
                                    theme: {
                                        color: '#ffbe33'
                                    },
                                    modal: {
                                        ondismiss: function() {
                                            console.log('Razorpay modal dismissed');
                                            btn.prop('disabled', false).html(originalText);
                                            // Check if payment was completed before dismiss
                                            if (currentOrderId) {
                                                alert('Payment window closed. If you completed the payment, please wait or check your order status.');
                                            }
                                        },
                                        escape: false,
                                        backdropclose: false
                                    },
                                    retry: {
                                        enabled: true,
                                        max_count: 3
                                    }
                                };
                                
                                console.log('Opening Razorpay with options:', {
                                    key: options.key,
                                    amount: options.amount,
                                    order_id: options.order_id
                                });
                                
                                try {
                                    var rzp = new Razorpay(options);
                                    
                                    rzp.on('payment.failed', function(response) {
                                        console.error('Payment failed:', response.error);
                                        alert('Payment failed: ' + response.error.description + '\n\nPlease try again.');
                                        btn.prop('disabled', false).html(originalText);
                                    });
                                    
                                    rzp.open();
                                } catch (err) {
                                    console.error('Razorpay initialization error:', err);
                                    alert('Error initializing payment. Please refresh and try again.');
                                    btn.prop('disabled', false).html(originalText);
                                }
                            },
                            error: function(xhr) {
                                console.error('Razorpay order error:', xhr);
                                alert('Error creating payment order. Please try again.');
                                btn.prop('disabled', false).html(originalText);
                            }
                        });
                    } else {
                        console.error('Order creation failed:', response);
                        alert(response.message || 'Error placing order. Please try again.');
                        btn.prop('disabled', false).html(originalText);
                    }
                },
                error: function(xhr) {
                    console.error('Order error:', xhr);
                    var errorMsg = 'Error placing order. Please try again.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                        errorMsg = Object.values(xhr.responseJSON.errors).flat().join('\n');
                    }
                    alert(errorMsg);
                    btn.prop('disabled', false).html(originalText);
                }
            });
        }
        // For COD, form submits normally
    });
    
    // Verify payment with retry logic
    function verifyPayment(orderId, paymentResponse, btn, originalText, retryCount) {
        console.log('Verifying payment, attempt:', retryCount + 1);
        
        $.ajax({
            url: '/payment/razorpay/' + orderId + '/verify',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                razorpay_payment_id: paymentResponse.razorpay_payment_id,
                razorpay_order_id: paymentResponse.razorpay_order_id,
                razorpay_signature: paymentResponse.razorpay_signature
            },
            timeout: 30000, // 30 second timeout
            success: function(verifyResponse) {
                console.log('Verify response:', verifyResponse);
                // Payment verified, redirect to success page
                window.location.href = '/order/success/' + orderId;
            },
            error: function(xhr, status, error) {
                console.error('Verify error:', status, error, xhr);
                
                // Retry up to 2 times
                if (retryCount < 2) {
                    console.log('Retrying verification...');
                    setTimeout(function() {
                        verifyPayment(orderId, paymentResponse, btn, originalText, retryCount + 1);
                    }, 2000);
                } else {
                    // After retries, still redirect to success page
                    // The payment was successful in Razorpay, verification might have failed
                    console.log('Verification failed after retries, redirecting anyway');
                    alert('Payment received! Redirecting to order confirmation...');
                    window.location.href = '/order/success/' + orderId;
                }
            }
        });
    }
});
</script>
@endpush
@endsection
