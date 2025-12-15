<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // Get cart items
    public function index()
    {
        $cart = session()->get('cart', []);
        $cartItems = [];
        $total = 0;

        foreach ($cart as $id => $item) {
            $menuItem = MenuItem::find($id);
            if ($menuItem) {
                $cartItems[] = [
                    'id' => $id,
                    'name' => $menuItem->name,
                    'price' => $menuItem->price,
                    'image' => $menuItem->image,
                    'quantity' => $item['quantity'],
                    'subtotal' => $menuItem->price * $item['quantity']
                ];
                $total += $menuItem->price * $item['quantity'];
            }
        }

        return response()->json([
            'items' => $cartItems,
            'total' => $total,
            'count' => count($cart)
        ]);
    }

    // Add item to cart
    public function add(Request $request)
    {
        $request->validate([
            'menu_item_id' => 'required|exists:menu_items,id',
            'quantity' => 'integer|min:1'
        ]);

        $menuItem = MenuItem::findOrFail($request->menu_item_id);
        $cart = session()->get('cart', []);
        $quantity = $request->quantity ?? 1;

        if (isset($cart[$menuItem->id])) {
            $cart[$menuItem->id]['quantity'] += $quantity;
        } else {
            $cart[$menuItem->id] = [
                'quantity' => $quantity,
                'price' => $menuItem->price
            ];
        }

        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'message' => $menuItem->name . ' added to cart!',
            'count' => count($cart)
        ]);
    }


    // Update cart item quantity
    public function update(Request $request)
    {
        $request->validate([
            'menu_item_id' => 'required|exists:menu_items,id',
            'quantity' => 'required|integer|min:0'
        ]);

        $cart = session()->get('cart', []);
        $id = $request->menu_item_id;

        if ($request->quantity == 0) {
            unset($cart[$id]);
        } else {
            if (isset($cart[$id])) {
                $cart[$id]['quantity'] = $request->quantity;
            }
        }

        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'count' => count($cart)
        ]);
    }

    // Remove item from cart
    public function remove(Request $request)
    {
        $cart = session()->get('cart', []);
        $id = $request->menu_item_id;

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return response()->json([
            'success' => true,
            'message' => 'Item removed from cart',
            'count' => count($cart)
        ]);
    }

    // Clear cart
    public function clear()
    {
        session()->forget('cart');
        return response()->json([
            'success' => true,
            'message' => 'Cart cleared',
            'count' => 0
        ]);
    }

    // Reorder - add items from previous order to cart
    public function reorder(Order $order)
    {
        // Verify order belongs to current user
        if ($order->user_id !== Auth::id()) {
            return back()->with('error', 'Unauthorized access.');
        }

        $cart = session()->get('cart', []);
        $addedItems = 0;

        // Get items from order
        $items = is_array($order->items) ? $order->items : [];
        
        foreach ($items as $item) {
            $menuItemId = $item['menu_item_id'] ?? null;
            $quantity = $item['quantity'] ?? 1;
            
            if ($menuItemId) {
                $menuItem = MenuItem::find($menuItemId);
                if ($menuItem && $menuItem->is_active) {
                    if (isset($cart[$menuItemId])) {
                        $cart[$menuItemId]['quantity'] += $quantity;
                    } else {
                        $cart[$menuItemId] = [
                            'quantity' => $quantity,
                            'price' => $menuItem->price
                        ];
                    }
                    $addedItems++;
                }
            }
        }

        session()->put('cart', $cart);

        if ($addedItems > 0) {
            return redirect()->route('checkout')->with('success', $addedItems . ' items added to cart from your previous order!');
        } else {
            return back()->with('error', 'Could not add items. Some items may no longer be available.');
        }
    }

    // Checkout page
    public function checkout()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('menu')->with('error', 'Your cart is empty!');
        }

        $cartItems = [];
        $total = 0;

        foreach ($cart as $id => $item) {
            $menuItem = MenuItem::find($id);
            if ($menuItem) {
                $cartItems[] = [
                    'id' => $id,
                    'menuItem' => $menuItem,
                    'quantity' => $item['quantity'],
                    'subtotal' => $menuItem->price * $item['quantity']
                ];
                $total += $menuItem->price * $item['quantity'];
            }
        }

        $user = Auth::user();
        $defaultAddress = null;
        $addresses = collect();
        
        if ($user) {
            $addresses = $user->addresses;
            $defaultAddress = $user->addresses()->where('is_default', true)->first();
        }
        
        return view('checkout', compact('cartItems', 'total', 'user', 'defaultAddress', 'addresses'));
    }

    // Place order
    public function placeOrder(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
        ]);
        
        // Get address - either from saved address or new input
        $customerAddress = $request->customer_address;
        if ($request->selected_address_id && Auth::check()) {
            $savedAddress = Auth::user()->addresses()->find($request->selected_address_id);
            if ($savedAddress) {
                $customerAddress = $savedAddress->address;
            }
        }
        
        $isAjax = $request->ajax() || $request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest';
        
        if (empty($customerAddress)) {
            if ($isAjax) {
                return response()->json(['success' => false, 'message' => 'Delivery address is required.'], 422);
            }
            return back()->withErrors(['customer_address' => 'Delivery address is required.'])->withInput();
        }

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            if ($isAjax) {
                return response()->json(['success' => false, 'message' => 'Your cart is empty!'], 422);
            }
            return back()->with('error', 'Your cart is empty!');
        }

        $total = 0;
        $itemsData = [];

        foreach ($cart as $id => $item) {
            $menuItem = MenuItem::find($id);
            if ($menuItem) {
                $itemsData[] = [
                    'menu_item_id' => $id,
                    'name' => $menuItem->name,
                    'quantity' => $item['quantity'],
                    'price' => $menuItem->price
                ];
                $total += $menuItem->price * $item['quantity'];
            }
        }

        $paymentMethod = $request->payment_method ?? 'cod';
        $paymentStatus = $paymentMethod === 'cod' ? 'pending' : 'awaiting';
        
        $order = Order::create([
            'user_id' => Auth::id(),
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'customer_email' => $request->customer_email ?? Auth::user()?->email,
            'customer_address' => $customerAddress,
            'items' => $itemsData,
            'total_amount' => $total,
            'status' => 'pending',
            'payment_method' => $paymentMethod,
            'payment_status' => $paymentStatus,
            'notes' => $request->notes,
        ]);

        // Create order items
        foreach ($cart as $id => $item) {
            $menuItem = MenuItem::find($id);
            if ($menuItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_item_id' => $id,
                    'quantity' => $item['quantity'],
                    'price' => $menuItem->price
                ]);
            }
        }

        // Clear cart
        session()->forget('cart');

        // If online payment via AJAX, return JSON
        if ($paymentMethod === 'online' && $isAjax) {
            return response()->json([
                'success' => true,
                'order_id' => $order->id,
                'total' => $total
            ]);
        }
        
        // If online payment via normal form submit, redirect to payment page
        if ($paymentMethod === 'online') {
            return redirect()->route('payment.razorpay', $order->id);
        }

        return redirect()->route('order.success', $order->id)->with('success', 'Order placed successfully!');
    }
    
    // Razorpay payment page
    public function razorpayPayment(Order $order)
    {
        // Verify order belongs to current user
        if ($order->user_id !== Auth::id()) {
            return redirect()->route('home')->with('error', 'Unauthorized access.');
        }
        
        // Check if already paid
        if ($order->payment_status === 'paid') {
            return redirect()->route('order.success', $order->id);
        }
        
        return view('payment.razorpay', compact('order'));
    }
    
    // Razorpay payment verification
    public function razorpayVerify(Request $request, Order $order)
    {
        \Log::info('Razorpay verification started', [
            'order_id' => $order->id,
            'razorpay_payment_id' => $request->razorpay_payment_id,
            'razorpay_order_id' => $request->razorpay_order_id,
            'has_signature' => !empty($request->razorpay_signature)
        ]);
        
        $request->validate([
            'razorpay_payment_id' => 'required',
            'razorpay_order_id' => 'required',
            'razorpay_signature' => 'required',
        ]);
        
        try {
            $api = new \Razorpay\Api\Api(config('razorpay.key_id'), config('razorpay.key_secret'));
            
            // Verify signature using SDK
            $attributes = [
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature
            ];
            
            $api->utility->verifyPaymentSignature($attributes);
            
            // Payment successful - update order
            $order->update([
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_order_id' => $request->razorpay_order_id,
                'payment_status' => 'paid',
                'online_payment_type' => 'razorpay',
            ]);
            
            \Log::info('Payment verified successfully', [
                'order_id' => $order->id, 
                'payment_id' => $request->razorpay_payment_id,
                'amount' => $order->total_amount
            ]);
            
            if ($request->ajax() || $request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
                return response()->json([
                    'success' => true, 
                    'message' => 'Payment successful!',
                    'redirect' => route('order.success', $order->id)
                ]);
            }
            
            return redirect()->route('order.success', $order->id)->with('success', 'Payment successful! Order placed.');
            
        } catch (\Razorpay\Api\Errors\SignatureVerificationError $e) {
            \Log::error('Payment signature verification failed', [
                'order_id' => $order->id, 
                'error' => $e->getMessage(),
                'razorpay_order_id' => $request->razorpay_order_id
            ]);
            
            $order->update(['payment_status' => 'failed']);
            
            if ($request->ajax() || $request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
                return response()->json(['success' => false, 'message' => 'Payment verification failed.'], 400);
            }
            
            return redirect()->route('order.success', $order->id)->with('error', 'Payment verification failed. Please contact support.');
            
        } catch (\Exception $e) {
            \Log::error('Payment verification exception', [
                'order_id' => $order->id, 
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            // Even if verification fails, if we have payment ID, mark as pending verification
            if ($request->razorpay_payment_id) {
                $order->update([
                    'razorpay_payment_id' => $request->razorpay_payment_id,
                    'razorpay_order_id' => $request->razorpay_order_id,
                    'payment_status' => 'pending_verification',
                    'online_payment_type' => 'razorpay',
                ]);
            }
            
            if ($request->ajax() || $request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
                return response()->json([
                    'success' => true, 
                    'message' => 'Payment received, verification pending.',
                    'redirect' => route('order.success', $order->id)
                ]);
            }
            
            return redirect()->route('order.success', $order->id)->with('info', 'Payment received. Verification in progress.');
        }
    }
    
    // Create Razorpay order
    public function createRazorpayOrder(Order $order)
    {
        try {
            $keyId = config('razorpay.key_id');
            $keySecret = config('razorpay.key_secret');
            
            \Log::info('Creating Razorpay order', [
                'order_id' => $order->id,
                'amount' => $order->total_amount,
                'key_id' => $keyId ? substr($keyId, 0, 10) . '...' : 'Not Set',
            ]);
            
            if (!$keyId || !$keySecret) {
                return response()->json(['error' => 'Razorpay keys not configured. Please check .env file.'], 500);
            }
            
            // Use Razorpay SDK
            $api = new \Razorpay\Api\Api($keyId, $keySecret);
            
            $orderData = [
                'receipt' => 'order_' . $order->id,
                'amount' => intval($order->total_amount * 100), // Amount in paise
                'currency' => 'INR',
                'notes' => [
                    'order_id' => $order->id,
                    'customer_name' => $order->customer_name
                ]
            ];
            
            $razorpayOrder = $api->order->create($orderData);
            
            \Log::info('Razorpay order created', ['razorpay_order_id' => $razorpayOrder->id]);
            
            // Update order with Razorpay order ID
            $order->update(['razorpay_order_id' => $razorpayOrder->id]);
            
            return response()->json([
                'id' => $razorpayOrder->id,
                'amount' => $razorpayOrder->amount,
                'currency' => $razorpayOrder->currency,
            ]);
            
        } catch (\Razorpay\Api\Errors\Error $e) {
            \Log::error('Razorpay API Error', ['message' => $e->getMessage()]);
            return response()->json(['error' => $e->getMessage()], 500);
        } catch (\Exception $e) {
            \Log::error('Razorpay Error', ['message' => $e->getMessage()]);
            return response()->json(['error' => 'Payment gateway error: ' . $e->getMessage()], 500);
        }
    }

    // Order success page
    public function orderSuccess(Order $order)
    {
        return view('order-success', compact('order'));
    }
}
