<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'persons' => 'required|integer|min:1|max:20',
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required|string',
            'notes' => 'nullable|string|max:500',
        ]);

        Booking::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'persons' => $request->persons,
            'booking_date' => $request->date,
            'booking_time' => $request->time,
            'notes' => $request->notes,
            'status' => 'pending',
        ]);

        $message = 'Table booked successfully! We will contact you shortly to confirm your reservation.';

        // If booking from home page, redirect to home with different session key
        if ($request->has('from_home')) {
            return redirect()->route('home')->with('booking_success', $message)->withFragment('book_section');
        }

        return back()->with('success', $message);
    }
}
