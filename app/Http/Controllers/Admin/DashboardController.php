<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Testimonial;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'categories' => Category::count(),
            'menu_items' => MenuItem::count(),
            'orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'bookings' => Booking::count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'testimonials' => Testimonial::count(),
        ];

        $recent_orders = Order::latest()->take(5)->get();
        $recent_bookings = Booking::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recent_orders', 'recent_bookings'));
    }
}
