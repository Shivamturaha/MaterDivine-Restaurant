<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Status Update</title>
</head>
<body style="margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #1a1a2e;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #1a1a2e; padding: 40px 20px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background: linear-gradient(135deg, #222831 0%, #1f1f2e 100%); border-radius: 20px; overflow: hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.3);">
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #ffbe33, #ff9500); padding: 30px; text-align: center;">
                            <h1 style="margin: 0; color: #222; font-size: 28px; font-weight: 700;">Feane Restaurant</h1>
                            <p style="margin: 5px 0 0; color: #333; font-size: 14px;">Delicious Food, Delivered Fresh</p>
                        </td>
                    </tr>
                    
                    <!-- Status Icon -->
                    <tr>
                        <td style="padding: 40px 40px 20px; text-align: center;">
                            @if($order->status === 'processing')
                                <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #007bff, #0056b3); border-radius: 50%; margin: 0 auto 20px; display: inline-flex; align-items: center; justify-content: center;">
                                    <span style="font-size: 40px;">🍳</span>
                                </div>
                                <h2 style="color: #fff; margin: 0 0 10px; font-size: 24px;">Your Order is Being Prepared!</h2>
                                <p style="color: #888; margin: 0;">Our chefs are cooking your delicious meal</p>
                            @elseif($order->status === 'completed')
                                <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #28a745, #20c997); border-radius: 50%; margin: 0 auto 20px; display: inline-flex; align-items: center; justify-content: center;">
                                    <span style="font-size: 40px;">✅</span>
                                </div>
                                <h2 style="color: #fff; margin: 0 0 10px; font-size: 24px;">Your Order is Ready!</h2>
                                <p style="color: #888; margin: 0;">Your food is packed and ready for delivery</p>
                            @elseif($order->status === 'delivered')
                                <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #28a745, #20c997); border-radius: 50%; margin: 0 auto 20px; display: inline-flex; align-items: center; justify-content: center;">
                                    <span style="font-size: 40px;">🎉</span>
                                </div>
                                <h2 style="color: #fff; margin: 0 0 10px; font-size: 24px;">Order Delivered!</h2>
                                <p style="color: #888; margin: 0;">Enjoy your meal! Thank you for ordering</p>
                            @elseif($order->status === 'cancelled')
                                <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #dc3545, #c82333); border-radius: 50%; margin: 0 auto 20px; display: inline-flex; align-items: center; justify-content: center;">
                                    <span style="font-size: 40px;">❌</span>
                                </div>
                                <h2 style="color: #fff; margin: 0 0 10px; font-size: 24px;">Order Cancelled</h2>
                                <p style="color: #888; margin: 0;">Your order has been cancelled</p>
                            @else
                                <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #ffc107, #ffbe33); border-radius: 50%; margin: 0 auto 20px; display: inline-flex; align-items: center; justify-content: center;">
                                    <span style="font-size: 40px;">📋</span>
                                </div>
                                <h2 style="color: #fff; margin: 0 0 10px; font-size: 24px;">Order Status Updated</h2>
                                <p style="color: #888; margin: 0;">Your order status has been updated</p>
                            @endif
                        </td>
                    </tr>
                    
                    <!-- Order Details -->
                    <tr>
                        <td style="padding: 0 40px 30px;">
                            <div style="background: rgba(255,255,255,0.03); border-radius: 15px; padding: 25px; border: 1px solid rgba(255,255,255,0.1);">
                                <h3 style="color: #ffbe33; margin: 0 0 20px; font-size: 16px;">Order Details</h3>
                                
                                <table width="100%" cellpadding="0" cellspacing="0">
                                    <tr>
                                        <td style="color: #888; padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.05);">Order Number</td>
                                        <td style="color: #ffbe33; padding: 8px 0; text-align: right; font-weight: 700; border-bottom: 1px solid rgba(255,255,255,0.05);">#{{ $order->id }}</td>
                                    </tr>
                                    <tr>
                                        <td style="color: #888; padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.05);">Status</td>
                                        <td style="padding: 8px 0; text-align: right; border-bottom: 1px solid rgba(255,255,255,0.05);">
                                            <span style="background: {{ $order->status === 'cancelled' ? '#dc354520' : '#28a74520' }}; color: {{ $order->status === 'cancelled' ? '#dc3545' : '#28a745' }}; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">{{ ucfirst($order->status) }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="color: #888; padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.05);">Total Amount</td>
                                        <td style="color: #fff; padding: 8px 0; text-align: right; font-weight: 600; border-bottom: 1px solid rgba(255,255,255,0.05);">₹{{ number_format($order->total_amount, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td style="color: #888; padding: 8px 0;">Delivery Address</td>
                                        <td style="color: #fff; padding: 8px 0; text-align: right; font-size: 13px;">{{ $order->customer_address }}</td>
                                    </tr>
                                </table>
                            </div>
                        </td>
                    </tr>
                    
                    <!-- Order Items -->
                    <tr>
                        <td style="padding: 0 40px 30px;">
                            <div style="background: rgba(255,255,255,0.03); border-radius: 15px; padding: 25px; border: 1px solid rgba(255,255,255,0.1);">
                                <h3 style="color: #ffbe33; margin: 0 0 20px; font-size: 16px;">Order Items</h3>
                                @foreach($order->items as $item)
                                <div style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid rgba(255,255,255,0.05);">
                                    <span style="color: #fff;">{{ $item['name'] ?? 'Item' }} x {{ $item['quantity'] ?? 1 }}</span>
                                    <span style="color: #ffbe33;">₹{{ number_format(($item['price'] ?? 0) * ($item['quantity'] ?? 1), 2) }}</span>
                                </div>
                                @endforeach
                            </div>
                        </td>
                    </tr>
                    
                    <!-- Footer -->
                    <tr>
                        <td style="padding: 30px 40px; background: rgba(0,0,0,0.2); text-align: center;">
                            <p style="color: #888; margin: 0 0 10px; font-size: 13px;">Questions? Contact us at support@feane.com</p>
                            <p style="color: #666; margin: 0; font-size: 12px;">© {{ date('Y') }} Feane Restaurant. All rights reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
