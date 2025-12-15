@extends('admin.layouts.app')

@section('title', 'Booking Details')
@section('page-title', 'Booking #' . $booking->id)

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-calendar-check me-2" style="color: #ffbe33;"></i>Booking Details</span>
                @php
                    $colors = ['pending' => 'warning', 'confirmed' => 'success', 'cancelled' => 'danger'];
                @endphp
                <span class="badge bg-{{ $colors[$booking->status] ?? 'secondary' }}">{{ ucfirst($booking->status) }}</span>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div style="background: rgba(255,255,255,0.03); border-radius: 12px; padding: 20px;">
                            <h6 style="color: #ffbe33; margin-bottom: 15px;"><i class="fas fa-user me-2"></i>Guest Information</h6>
                            <p style="color: #fff; margin: 0 0 10px;"><strong>Name:</strong> {{ $booking->name }}</p>
                            <p style="color: #fff; margin: 0 0 10px;"><strong>Phone:</strong> {{ $booking->phone }}</p>
                            <p style="color: #fff; margin: 0;"><strong>Email:</strong> {{ $booking->email }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div style="background: rgba(255,255,255,0.03); border-radius: 12px; padding: 20px;">
                            <h6 style="color: #ffbe33; margin-bottom: 15px;"><i class="fas fa-calendar me-2"></i>Reservation Details</h6>
                            <p style="color: #fff; margin: 0 0 10px;"><strong>Date:</strong> {{ $booking->booking_date->format('l, F d, Y') }}</p>
                            <p style="color: #fff; margin: 0 0 10px;"><strong>Time:</strong> {{ $booking->booking_time ? \Carbon\Carbon::parse($booking->booking_time)->format('h:i A') : 'Not specified' }}</p>
                            <p style="color: #fff; margin: 0;"><strong>Guests:</strong> {{ $booking->persons }} persons</p>
                        </div>
                    </div>
                    @if($booking->notes)
                    <div class="col-12">
                        <div style="background: rgba(255,255,255,0.03); border-radius: 12px; padding: 20px;">
                            <h6 style="color: #ffbe33; margin-bottom: 15px;"><i class="fas fa-sticky-note me-2"></i>Special Notes</h6>
                            <p style="color: #aaa; margin: 0;">{{ $booking->notes }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-cog me-2" style="color: #ffbe33;"></i>Actions
            </div>
            <div class="card-body">
                <form action="{{ route('admin.bookings.status', $booking) }}" method="POST" class="mb-3">
                    @csrf @method('PATCH')
                    <label class="form-label">Update Status</label>
                    <select name="status" class="form-select mb-3">
                        @foreach(['pending', 'confirmed', 'cancelled'] as $status)
                            <option value="{{ $status }}" {{ $booking->status == $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-save me-2"></i>Update Status
                    </button>
                </form>
                
                <hr style="border-color: rgba(255,255,255,0.1);">
                
                <form action="{{ route('admin.bookings.destroy', $booking) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this booking?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger w-100">
                        <i class="fas fa-trash me-2"></i>Delete Booking
                    </button>
                </form>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <i class="fas fa-info-circle me-2" style="color: #ffbe33;"></i>Booking Info
            </div>
            <div class="card-body">
                <p style="color: #888; margin: 0 0 10px; font-size: 13px;">
                    <strong style="color: #fff;">Created:</strong><br>
                    {{ $booking->created_at->format('M d, Y h:i A') }}
                </p>
                <p style="color: #888; margin: 0; font-size: 13px;">
                    <strong style="color: #fff;">Last Updated:</strong><br>
                    {{ $booking->updated_at->format('M d, Y h:i A') }}
                </p>
            </div>
        </div>
    </div>
</div>

<a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-light mt-3">
    <i class="fas fa-arrow-left me-2"></i>Back to Bookings
</a>
@endsection
