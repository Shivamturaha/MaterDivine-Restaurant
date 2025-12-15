<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\OrderStatusMail;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::latest()->paginate(5);
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,completed,delivered,cancelled',
        ]);

        $oldStatus = $order->status;
        $newStatus = $request->status;
        
        // Only send email if status actually changed
        if ($oldStatus !== $newStatus) {
            $order->update(['status' => $newStatus]);
            
            // Send email notification if customer has email
            $emailSent = false;
            if ($order->customer_email) {
                try {
                    Mail::to($order->customer_email)->send(new OrderStatusMail($order, $oldStatus));
                    $emailSent = true;
                } catch (\Exception $e) {
                    \Log::error('Failed to send order status email: ' . $e->getMessage());
                }
            }
            
            if ($emailSent) {
                return back()->with('success', 'Order status updated and email notification sent!');
            } else {
                return back()->with('warning', 'Order status updated but email could not be sent.');
            }
        }

        return back()->with('info', 'Order status unchanged.');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('admin.orders.index')->with('success', 'Order deleted successfully.');
    }
}
