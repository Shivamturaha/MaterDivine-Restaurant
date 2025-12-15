<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\BookingStatusMail;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::latest()->paginate(5);
        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        return view('admin.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled',
        ]);

        $oldStatus = $booking->status;
        $newStatus = $request->status;
        
        // Only send email if status actually changed
        if ($oldStatus !== $newStatus) {
            $booking->update(['status' => $newStatus]);
            
            // Send email notification if customer has email
            $emailSent = false;
            if ($booking->email) {
                try {
                    Mail::to($booking->email)->send(new BookingStatusMail($booking, $oldStatus));
                    $emailSent = true;
                } catch (\Exception $e) {
                    \Log::error('Failed to send booking status email: ' . $e->getMessage());
                }
            }
            
            if ($emailSent) {
                return back()->with('success', 'Booking status updated and email notification sent!');
            } else {
                return back()->with('warning', 'Booking status updated but email could not be sent.');
            }
        }

        return back()->with('info', 'Booking status unchanged.');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();
        return redirect()->route('admin.bookings.index')->with('success', 'Booking deleted successfully.');
    }
}
