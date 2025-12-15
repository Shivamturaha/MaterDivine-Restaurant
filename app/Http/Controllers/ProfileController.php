<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\UserAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $addresses = $user->addresses;
        
        // Use separate page parameters for orders and bookings
        $orders = $user->orders()->latest()->paginate(5, ['*'], 'orders_page');
        
        // Get bookings by user_id OR by email (for old bookings before login)
        $bookings = Booking::where('user_id', $user->id)
            ->orWhere('email', $user->email)
            ->latest()
            ->paginate(5, ['*'], 'bookings_page');
        
        // Determine active tab based on pagination
        $activeTab = 'profile';
        if ($request->has('orders_page')) {
            $activeTab = 'orders';
        } elseif ($request->has('bookings_page')) {
            $activeTab = 'bookings';
        } elseif ($request->has('tab')) {
            $activeTab = $request->tab;
        }
            
        return view('profile.index', compact('user', 'addresses', 'orders', 'bookings', 'activeTab'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
        ]);

        $user->update($request->only('name', 'email', 'phone'));

        return back()->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Password changed successfully.');
    }

    public function storeAddress(Request $request)
    {
        $request->validate([
            'type' => 'required|in:home,office,other',
            'address' => 'required|string|max:500',
            'label' => 'nullable|string|max:100',
        ]);

        $user = Auth::user();

        if ($request->is_default) {
            $user->addresses()->update(['is_default' => false]);
        }

        $user->addresses()->create([
            'type' => $request->type,
            'label' => $request->label,
            'address' => $request->address,
            'is_default' => $request->boolean('is_default'),
        ]);

        return back()->with('success', 'Address added successfully.');
    }

    public function updateAddress(Request $request, UserAddress $address)
    {
        if ($address->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'type' => 'required|in:home,office,other',
            'address' => 'required|string|max:500',
        ]);

        if ($request->is_default) {
            Auth::user()->addresses()->update(['is_default' => false]);
        }

        $address->update([
            'type' => $request->type,
            'label' => $request->label,
            'address' => $request->address,
            'is_default' => $request->boolean('is_default'),
        ]);

        return back()->with('success', 'Address updated successfully.');
    }

    public function deleteAddress(UserAddress $address)
    {
        if ($address->user_id !== Auth::id()) {
            abort(403);
        }

        $address->delete();
        return back()->with('success', 'Address deleted successfully.');
    }
}
