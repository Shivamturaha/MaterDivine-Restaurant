<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\MenuItemController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\BookingController as FrontBookingController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\SearchController;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Testimonial;
use App\Models\Setting;

// Frontend Routes
Route::get('/', function () {
    $categories = Category::where('is_active', true)->get();
    $menuItems = MenuItem::where('is_active', true)->with('category')->take(9)->get();
    $testimonials = Testimonial::where('is_active', true)->get();
    return view('index', compact('categories', 'menuItems', 'testimonials'));
})->name('home');

Route::get('/menu', function () {
    $categories = Category::where('is_active', true)->get();
    $menuItems = MenuItem::where('is_active', true)->with('category')->get();
    return view('menu', compact('categories', 'menuItems'));
})->name('menu');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/book', function () {
    return view('book');
})->name('book');

Route::post('/book', [FrontBookingController::class, 'store'])->name('booking.store');

// Search Routes
Route::get('/search', [SearchController::class, 'search'])->name('search');
Route::get('/search/suggestions', [SearchController::class, 'suggestions'])->name('search.suggestions');

// Cart Routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/reorder/{order}', [CartController::class, 'reorder'])->name('cart.reorder')->middleware('auth');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');
Route::post('/checkout', [CartController::class, 'placeOrder'])->name('checkout.place');
Route::get('/order/success/{order}', [CartController::class, 'orderSuccess'])->name('order.success');

// Razorpay Payment Routes
Route::middleware('auth')->group(function () {
    Route::get('/payment/razorpay/{order}', [CartController::class, 'razorpayPayment'])->name('payment.razorpay');
    Route::post('/payment/razorpay/{order}/create-order', [CartController::class, 'createRazorpayOrder'])->name('payment.razorpay.create');
    Route::post('/payment/razorpay/{order}/verify', [CartController::class, 'razorpayVerify'])->name('payment.razorpay.verify');
});

// Test Razorpay connection (remove in production)
Route::get('/test-razorpay', function() {
    try {
        $keyId = config('razorpay.key_id');
        $keySecret = config('razorpay.key_secret');
        
        if (!$keyId || !$keySecret) {
            return response()->json([
                'status' => 'error',
                'message' => 'Razorpay keys not found in config',
                'key_id' => $keyId ? 'Set' : 'Not Set',
                'key_secret' => $keySecret ? 'Set' : 'Not Set',
            ]);
        }
        
        $api = new \Razorpay\Api\Api($keyId, $keySecret);
        
        // Try to create a test order
        $order = $api->order->create([
            'receipt' => 'test_' . time(),
            'amount' => 100, // 1 rupee in paise
            'currency' => 'INR'
        ]);
        
        return response()->json([
            'status' => 'success',
            'message' => 'Razorpay connection successful!',
            'test_order_id' => $order->id,
            'key_id' => substr($keyId, 0, 15) . '...',
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage(),
            'key_id' => config('razorpay.key_id') ? substr(config('razorpay.key_id'), 0, 15) . '...' : 'Not Set',
        ]);
    }
});

// User Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// User Profile Routes
Route::middleware('auth')->prefix('profile')->name('profile.')->group(function () {
    Route::get('/', [ProfileController::class, 'index'])->name('index');
    Route::put('/update', [ProfileController::class, 'update'])->name('update');
    Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password');
    Route::post('/addresses', [ProfileController::class, 'storeAddress'])->name('addresses.store');
    Route::put('/addresses/{address}', [ProfileController::class, 'updateAddress'])->name('addresses.update');
    Route::delete('/addresses/{address}', [ProfileController::class, 'deleteAddress'])->name('addresses.destroy');
});

// Admin Auth Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Protected Admin Routes
    Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('menu-items', MenuItemController::class)->except(['show']);
        
        Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
        Route::delete('orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');
        
        Route::get('bookings', [BookingController::class, 'index'])->name('bookings.index');
        Route::get('bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
        Route::patch('bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.status');
        Route::delete('bookings/{booking}', [BookingController::class, 'destroy'])->name('bookings.destroy');
        
        Route::resource('testimonials', TestimonialController::class)->except(['show']);
        
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
    });
});
