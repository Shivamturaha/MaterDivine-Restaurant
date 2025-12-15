@extends('layouts.app')

@section('title', 'My Profile - Feane')

@section('body-class', 'class="sub_page"')

@section('content')
@include('partials.header')

<section class="profile_section" style="min-height: 100vh; background: linear-gradient(135deg, #1f1f2e 0%, #222831 50%, #1a1a2e 100%); padding: 120px 0 60px;">
    <div class="container">
        
        <!-- Profile Header -->
        <div class="profile_header text-center mb-5">
            <div style="width: 100px; height: 100px; background: linear-gradient(135deg, #ffbe33, #ff9500); border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; box-shadow: 0 10px 30px rgba(255,190,51,0.3);">
                <i class="fa fa-user" style="font-size: 45px; color: #222;"></i>
            </div>
            <h2 style="font-family: 'Dancing Script', cursive; font-size: 42px; color: #fff;">{{ $user->name }}</h2>
            <p style="color: #888;">{{ $user->email }}</p>
        </div>
        
        @if(session('success'))
            <div class="alert" style="background: rgba(40,167,69,0.2); border: 1px solid #28a745; color: #28a745; border-radius: 12px; padding: 15px 20px; margin-bottom: 30px;">
                <i class="fa fa-check-circle mr-2"></i>{{ session('success') }}
            </div>
        @endif

        <!-- Profile Tabs -->
        <div class="profile_tabs mb-4">
            <ul class="nav nav-pills justify-content-center" id="profileTabs" role="tablist" style="gap: 10px;">
                <li class="nav-item">
                    <a class="nav-link {{ $activeTab == 'profile' ? 'active' : '' }}" id="profile-tab" data-toggle="tab" href="#profile" role="tab" 
                       style="{{ $activeTab == 'profile' ? 'background: rgba(255,190,51,0.1); border: 2px solid #ffbe33; color: #ffbe33;' : 'background: rgba(255,255,255,0.05); border: 2px solid rgba(255,255,255,0.1); color: #fff;' }} border-radius: 30px; padding: 12px 25px; font-weight: 600;">
                        <i class="fa fa-user mr-2"></i>Profile
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $activeTab == 'orders' ? 'active' : '' }}" id="orders-tab" data-toggle="tab" href="#orders" role="tab"
                       style="{{ $activeTab == 'orders' ? 'background: rgba(255,190,51,0.1); border: 2px solid #ffbe33; color: #ffbe33;' : 'background: rgba(255,255,255,0.05); border: 2px solid rgba(255,255,255,0.1); color: #fff;' }} border-radius: 30px; padding: 12px 25px; font-weight: 600;">
                        <i class="fa fa-shopping-bag mr-2"></i>Orders
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $activeTab == 'bookings' ? 'active' : '' }}" id="bookings-tab" data-toggle="tab" href="#bookings" role="tab"
                       style="{{ $activeTab == 'bookings' ? 'background: rgba(255,190,51,0.1); border: 2px solid #ffbe33; color: #ffbe33;' : 'background: rgba(255,255,255,0.05); border: 2px solid rgba(255,255,255,0.1); color: #fff;' }} border-radius: 30px; padding: 12px 25px; font-weight: 600;">
                        <i class="fa fa-calendar mr-2"></i>Bookings
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $activeTab == 'addresses' ? 'active' : '' }}" id="addresses-tab" data-toggle="tab" href="#addresses" role="tab"
                       style="{{ $activeTab == 'addresses' ? 'background: rgba(255,190,51,0.1); border: 2px solid #ffbe33; color: #ffbe33;' : 'background: rgba(255,255,255,0.05); border: 2px solid rgba(255,255,255,0.1); color: #fff;' }} border-radius: 30px; padding: 12px 25px; font-weight: 600;">
                        <i class="fa fa-map-marker mr-2"></i>Addresses
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $activeTab == 'password' ? 'active' : '' }}" id="password-tab" data-toggle="tab" href="#password" role="tab"
                       style="{{ $activeTab == 'password' ? 'background: rgba(255,190,51,0.1); border: 2px solid #ffbe33; color: #ffbe33;' : 'background: rgba(255,255,255,0.05); border: 2px solid rgba(255,255,255,0.1); color: #fff;' }} border-radius: 30px; padding: 12px 25px; font-weight: 600;">
                        <i class="fa fa-lock mr-2"></i>Security
                    </a>
                </li>
            </ul>
        </div>

        <div class="tab-content" id="profileTabsContent">
            
            <!-- Profile Tab -->
            <div class="tab-pane fade {{ $activeTab == 'profile' ? 'show active' : '' }}" id="profile" role="tabpanel">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="profile_card" style="background: rgba(34, 40, 49, 0.95); border-radius: 20px; padding: 40px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); border: 1px solid rgba(255,190,51,0.1);">
                            <h4 style="color: #ffbe33; margin-bottom: 30px; font-weight: 600;">
                                <i class="fa fa-id-card mr-2"></i>Personal Information
                            </h4>
                            <form action="{{ route('profile.update') }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-4">
                                            <label style="color: #aaa; font-size: 13px; margin-bottom: 8px; display: block;">Full Name</label>
                                            <input type="text" name="name" class="form-control" value="{{ $user->name }}" required
                                                   style="background: rgba(255,255,255,0.05); border: 2px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 15px 20px; color: #fff; font-size: 15px;">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-4">
                                            <label style="color: #aaa; font-size: 13px; margin-bottom: 8px; display: block;">Phone Number</label>
                                            <input type="text" name="phone" class="form-control" value="{{ $user->phone }}" placeholder="+91 98765 43210"
                                                   style="background: rgba(255,255,255,0.05); border: 2px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 15px 20px; color: #fff; font-size: 15px;">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group mb-4">
                                    <label style="color: #aaa; font-size: 13px; margin-bottom: 8px; display: block;">Email Address</label>
                                    <input type="email" name="email" class="form-control" value="{{ $user->email }}" required
                                           style="background: rgba(255,255,255,0.05); border: 2px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 15px 20px; color: #fff; font-size: 15px;">
                                </div>
                                <button type="submit" style="background: linear-gradient(135deg, #ffbe33, #ff9500); border: none; border-radius: 12px; padding: 14px 35px; color: #222; font-size: 15px; font-weight: 700; cursor: pointer; transition: all 0.3s;">
                                    <i class="fa fa-save mr-2"></i>Save Changes
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Orders Tab -->
            <div class="tab-pane fade {{ $activeTab == 'orders' ? 'show active' : '' }}" id="orders" role="tabpanel">
                <div class="profile_card" style="background: rgba(34, 40, 49, 0.95); border-radius: 20px; padding: 40px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); border: 1px solid rgba(255,190,51,0.1);">
                    <h4 style="color: #ffbe33; margin-bottom: 30px; font-weight: 600;">
                        <i class="fa fa-history mr-2"></i>Order History
                    </h4>
                    @if($orders->count() > 0)
                        <div class="orders_list">
                            @foreach($orders as $order)
                            <div class="order_item" style="background: rgba(255,255,255,0.03); border-radius: 15px; padding: 25px; margin-bottom: 20px; border: 1px solid rgba(255,255,255,0.05);">
                                <div class="row align-items-center">
                                    <div class="col-md-2">
                                        <div style="background: linear-gradient(135deg, #ffbe33, #ff9500); border-radius: 12px; padding: 15px; text-align: center;">
                                            <i class="fa fa-shopping-bag" style="font-size: 24px; color: #222;"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <h5 style="color: #fff; margin: 0;">Order #{{ $order->id }}</h5>
                                        <p style="color: #888; margin: 5px 0 0; font-size: 14px;">
                                            <i class="fa fa-calendar mr-1"></i>{{ $order->created_at->format('d M Y, h:i A') }}
                                        </p>
                                    </div>
                                    <div class="col-md-2 text-center">
                                        <span style="color: #aaa; font-size: 13px;">Items</span>
                                        <h5 style="color: #fff; margin: 5px 0 0;">{{ is_array($order->items) ? count($order->items) : 0 }}</h5>
                                    </div>
                                    <div class="col-md-2 text-center">
                                        <span style="color: #aaa; font-size: 13px;">Total</span>
                                        <h5 style="color: #ffbe33; margin: 5px 0 0;">₹{{ number_format($order->total_amount, 2) }}</h5>
                                    </div>
                                    <div class="col-md-2 text-right">
                                        @php
                                            $statusColors = [
                                                'pending' => '#ffc107',
                                                'preparing' => '#17a2b8',
                                                'ready' => '#28a745',
                                                'delivered' => '#28a745',
                                                'cancelled' => '#dc3545'
                                            ];
                                            $color = $statusColors[$order->status] ?? '#6c757d';
                                        @endphp
                                        <span style="background: {{ $color }}20; color: {{ $color }}; padding: 8px 15px; border-radius: 20px; font-size: 13px; font-weight: 600;">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                        <form action="{{ route('cart.reorder', $order) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm mt-2" style="background: transparent; border: 1px solid #ffbe33; color: #ffbe33; border-radius: 8px; padding: 6px 15px; font-size: 12px; cursor: pointer;">
                                                <i class="fa fa-refresh mr-1"></i>Re-order
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <!-- Pagination -->
                        <div class="mt-4 d-flex justify-content-center">
                            {{ $orders->links('pagination::bootstrap-4') }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fa fa-shopping-bag" style="font-size: 60px; color: #444; margin-bottom: 20px;"></i>
                            <h5 style="color: #888;">No orders yet</h5>
                            <p style="color: #666;">Start ordering delicious food from our menu!</p>
                            <a href="{{ route('menu') }}" style="background: linear-gradient(135deg, #ffbe33, #ff9500); border: none; border-radius: 12px; padding: 12px 30px; color: #222; font-weight: 600; text-decoration: none; display: inline-block; margin-top: 10px;">
                                <i class="fa fa-cutlery mr-2"></i>Browse Menu
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Bookings Tab -->
            <div class="tab-pane fade {{ $activeTab == 'bookings' ? 'show active' : '' }}" id="bookings" role="tabpanel">
                <div class="profile_card" style="background: rgba(34, 40, 49, 0.95); border-radius: 20px; padding: 40px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); border: 1px solid rgba(255,190,51,0.1);">
                    <h4 style="color: #ffbe33; margin-bottom: 30px; font-weight: 600;">
                        <i class="fa fa-calendar-check-o mr-2"></i>My Table Bookings
                    </h4>
                    @if($bookings->count() > 0)
                        <div class="bookings_list">
                            @foreach($bookings as $booking)
                            <div class="booking_item" style="background: rgba(255,255,255,0.03); border-radius: 15px; padding: 25px; margin-bottom: 20px; border: 1px solid rgba(255,255,255,0.05);">
                                <div class="row align-items-center">
                                    <div class="col-md-2">
                                        <div style="background: linear-gradient(135deg, #17a2b8, #138496); border-radius: 12px; padding: 15px; text-align: center;">
                                            <i class="fa fa-calendar" style="font-size: 24px; color: #fff;"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <h5 style="color: #fff; margin: 0;">
                                            <i class="fa fa-calendar mr-2" style="color: #ffbe33;"></i>{{ $booking->booking_date->format('d M Y') }}
                                        </h5>
                                        <p style="color: #888; margin: 5px 0 0; font-size: 14px;">
                                            <i class="fa fa-clock-o mr-1"></i>{{ \Carbon\Carbon::parse($booking->booking_time)->format('h:i A') }}
                                        </p>
                                    </div>
                                    <div class="col-md-2 text-center">
                                        <span style="color: #aaa; font-size: 13px;">Guests</span>
                                        <h5 style="color: #fff; margin: 5px 0 0;">
                                            <i class="fa fa-users mr-1" style="color: #ffbe33;"></i>{{ $booking->persons }}
                                        </h5>
                                    </div>
                                    <div class="col-md-2 text-center">
                                        <span style="color: #aaa; font-size: 13px;">Booked On</span>
                                        <p style="color: #888; margin: 5px 0 0; font-size: 13px;">{{ $booking->created_at->format('d M Y') }}</p>
                                    </div>
                                    <div class="col-md-2 text-right">
                                        @php
                                            $bookingStatusColors = [
                                                'pending' => '#ffc107',
                                                'confirmed' => '#28a745',
                                                'cancelled' => '#dc3545'
                                            ];
                                            $bookingColor = $bookingStatusColors[$booking->status] ?? '#6c757d';
                                        @endphp
                                        <span style="background: {{ $bookingColor }}20; color: {{ $bookingColor }}; padding: 8px 15px; border-radius: 20px; font-size: 13px; font-weight: 600; display: inline-block;">
                                            <i class="fa fa-{{ $booking->status == 'confirmed' ? 'check' : ($booking->status == 'cancelled' ? 'times' : 'clock-o') }} mr-1"></i>
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                    </div>
                                </div>
                                @if($booking->notes)
                                <div class="mt-3 pt-3" style="border-top: 1px solid rgba(255,255,255,0.05);">
                                    <p style="color: #888; margin: 0; font-size: 13px;">
                                        <i class="fa fa-sticky-note mr-2" style="color: #ffbe33;"></i>{{ $booking->notes }}
                                    </p>
                                </div>
                                @endif
                            </div>
                            @endforeach
                        </div>
                        <!-- Pagination -->
                        <div class="mt-4 d-flex justify-content-center">
                            {{ $bookings->links('pagination::bootstrap-4') }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fa fa-calendar" style="font-size: 60px; color: #444; margin-bottom: 20px;"></i>
                            <h5 style="color: #888;">No table bookings yet</h5>
                            <p style="color: #666;">Book a table for a wonderful dining experience!</p>
                            <a href="{{ route('book') }}" style="background: linear-gradient(135deg, #ffbe33, #ff9500); border: none; border-radius: 12px; padding: 12px 30px; color: #222; font-weight: 600; text-decoration: none; display: inline-block; margin-top: 10px;">
                                <i class="fa fa-calendar-plus-o mr-2"></i>Book a Table
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Addresses Tab -->
            <div class="tab-pane fade {{ $activeTab == 'addresses' ? 'show active' : '' }}" id="addresses" role="tabpanel">
                <div class="row">
                    <div class="col-lg-5">
                        <div class="profile_card" style="background: rgba(34, 40, 49, 0.95); border-radius: 20px; padding: 40px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); border: 1px solid rgba(255,190,51,0.1); height: 100%;">
                            <h4 style="color: #ffbe33; margin-bottom: 30px; font-weight: 600;">
                                <i class="fa fa-plus-circle mr-2"></i>Add New Address
                            </h4>
                            <form action="{{ route('profile.addresses.store') }}" method="POST">
                                @csrf
                                <div class="form-group mb-4">
                                    <label style="color: #aaa; font-size: 13px; margin-bottom: 8px; display: block;">Address Type</label>
                                    <div class="d-flex" style="gap: 10px;">
                                        <label style="flex: 1; cursor: pointer;">
                                            <input type="radio" name="type" value="home" checked style="display: none;">
                                            <div class="address_type_btn" style="background: rgba(255,190,51,0.1); border: 2px solid #ffbe33; border-radius: 12px; padding: 15px; text-align: center; color: #ffbe33; transition: all 0.3s;">
                                                <i class="fa fa-home" style="font-size: 20px;"></i>
                                                <p style="margin: 8px 0 0; font-size: 13px;">Home</p>
                                            </div>
                                        </label>
                                        <label style="flex: 1; cursor: pointer;">
                                            <input type="radio" name="type" value="office" style="display: none;">
                                            <div class="address_type_btn" style="background: rgba(255,255,255,0.05); border: 2px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 15px; text-align: center; color: #888; transition: all 0.3s;">
                                                <i class="fa fa-building" style="font-size: 20px;"></i>
                                                <p style="margin: 8px 0 0; font-size: 13px;">Office</p>
                                            </div>
                                        </label>
                                        <label style="flex: 1; cursor: pointer;">
                                            <input type="radio" name="type" value="other" style="display: none;">
                                            <div class="address_type_btn" style="background: rgba(255,255,255,0.05); border: 2px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 15px; text-align: center; color: #888; transition: all 0.3s;">
                                                <i class="fa fa-map-marker" style="font-size: 20px;"></i>
                                                <p style="margin: 8px 0 0; font-size: 13px;">Other</p>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                                <div class="form-group mb-4">
                                    <label style="color: #aaa; font-size: 13px; margin-bottom: 8px; display: block;">Label (Optional)</label>
                                    <input type="text" name="label" class="form-control" placeholder="e.g., My Apartment"
                                           style="background: rgba(255,255,255,0.05); border: 2px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 15px 20px; color: #fff; font-size: 15px;">
                                </div>
                                <div class="form-group mb-4">
                                    <label style="color: #aaa; font-size: 13px; margin-bottom: 8px; display: block;">Full Address</label>
                                    <textarea name="address" class="form-control" rows="3" required placeholder="Enter complete address with landmark..."
                                              style="background: rgba(255,255,255,0.05); border: 2px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 15px 20px; color: #fff; font-size: 15px; resize: none;"></textarea>
                                </div>
                                <div class="form-group mb-4">
                                    <label style="color: #aaa; font-size: 14px; cursor: pointer; display: flex; align-items: center;">
                                        <input type="checkbox" name="is_default" value="1" style="width: 18px; height: 18px; margin-right: 10px; accent-color: #ffbe33;">
                                        Set as default delivery address
                                    </label>
                                </div>
                                <button type="submit" style="width: 100%; background: linear-gradient(135deg, #ffbe33, #ff9500); border: none; border-radius: 12px; padding: 14px; color: #222; font-size: 15px; font-weight: 700; cursor: pointer;">
                                    <i class="fa fa-plus mr-2"></i>Add Address
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="profile_card" style="background: rgba(34, 40, 49, 0.95); border-radius: 20px; padding: 40px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); border: 1px solid rgba(255,190,51,0.1);">
                            <h4 style="color: #ffbe33; margin-bottom: 30px; font-weight: 600;">
                                <i class="fa fa-map mr-2"></i>Saved Addresses
                            </h4>
                            @forelse($addresses as $address)
                                <div class="address_card" style="background: rgba(255,255,255,0.03); border-radius: 15px; padding: 20px; margin-bottom: 15px; border: 1px solid rgba(255,255,255,0.05); position: relative;">
                                    @if($address->is_default)
                                        <span style="position: absolute; top: 15px; right: 15px; background: #28a74520; color: #28a745; padding: 5px 12px; border-radius: 15px; font-size: 11px; font-weight: 600;">
                                            <i class="fa fa-check mr-1"></i>Default
                                        </span>
                                    @endif
                                    <div class="d-flex align-items-start">
                                        <div style="width: 50px; height: 50px; background: {{ $address->type == 'home' ? '#ffbe3320' : ($address->type == 'office' ? '#17a2b820' : '#6c757d20') }}; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                                            <i class="fa fa-{{ $address->type == 'home' ? 'home' : ($address->type == 'office' ? 'building' : 'map-marker') }}" 
                                               style="font-size: 20px; color: {{ $address->type == 'home' ? '#ffbe33' : ($address->type == 'office' ? '#17a2b8' : '#6c757d') }};"></i>
                                        </div>
                                        <div style="flex: 1;">
                                            <h6 style="color: #fff; margin: 0 0 5px;">
                                                {{ ucfirst($address->type) }}
                                                @if($address->label)
                                                    <span style="color: #888; font-weight: normal;"> - {{ $address->label }}</span>
                                                @endif
                                            </h6>
                                            <p style="color: #aaa; margin: 0; font-size: 14px; line-height: 1.5;">{{ $address->address }}</p>
                                        </div>
                                    </div>
                                    <div class="mt-3 text-right">
                                        <form action="{{ route('profile.addresses.destroy', $address) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Delete this address?')" 
                                                    style="background: transparent; border: 1px solid #dc3545; color: #dc3545; border-radius: 8px; padding: 6px 15px; font-size: 12px; cursor: pointer;">
                                                <i class="fa fa-trash mr-1"></i>Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-4">
                                    <i class="fa fa-map-marker" style="font-size: 50px; color: #444; margin-bottom: 15px;"></i>
                                    <p style="color: #888;">No addresses saved yet</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Password Tab -->
            <div class="tab-pane fade {{ $activeTab == 'password' ? 'show active' : '' }}" id="password" role="tabpanel">
                <div class="row justify-content-center">
                    <div class="col-lg-6">
                        <div class="profile_card" style="background: rgba(34, 40, 49, 0.95); border-radius: 20px; padding: 40px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); border: 1px solid rgba(255,190,51,0.1);">
                            <div class="text-center mb-4">
                                <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #ffbe33, #ff9500); border-radius: 50%; margin: 0 auto 15px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fa fa-shield" style="font-size: 30px; color: #222;"></i>
                                </div>
                                <h4 style="color: #fff;">Change Password</h4>
                                <p style="color: #888; font-size: 14px;">Keep your account secure</p>
                            </div>
                            
                            @error('current_password')
                                <div class="alert" style="background: rgba(220,53,69,0.2); border: 1px solid #dc3545; color: #dc3545; border-radius: 10px; padding: 12px;">
                                    <i class="fa fa-exclamation-circle mr-2"></i>{{ $message }}
                                </div>
                            @enderror
                            
                            <form action="{{ route('profile.password') }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="form-group mb-4">
                                    <label style="color: #aaa; font-size: 13px; margin-bottom: 8px; display: block;">Current Password</label>
                                    <input type="password" name="current_password" class="form-control" required placeholder="Enter current password"
                                           style="background: rgba(255,255,255,0.05); border: 2px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 15px 20px; color: #fff; font-size: 15px;">
                                </div>
                                <div class="form-group mb-4">
                                    <label style="color: #aaa; font-size: 13px; margin-bottom: 8px; display: block;">New Password</label>
                                    <input type="password" name="password" class="form-control" required placeholder="Min 6 characters"
                                           style="background: rgba(255,255,255,0.05); border: 2px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 15px 20px; color: #fff; font-size: 15px;">
                                </div>
                                <div class="form-group mb-4">
                                    <label style="color: #aaa; font-size: 13px; margin-bottom: 8px; display: block;">Confirm New Password</label>
                                    <input type="password" name="password_confirmation" class="form-control" required placeholder="Repeat new password"
                                           style="background: rgba(255,255,255,0.05); border: 2px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 15px 20px; color: #fff; font-size: 15px;">
                                </div>
                                <button type="submit" style="width: 100%; background: linear-gradient(135deg, #ffbe33, #ff9500); border: none; border-radius: 12px; padding: 14px; color: #222; font-size: 15px; font-weight: 700; cursor: pointer;">
                                    <i class="fa fa-lock mr-2"></i>Update Password
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@push('styles')
<style>
    .profile_section input:focus,
    .profile_section textarea:focus,
    .profile_section select:focus {
        border-color: #ffbe33 !important;
        box-shadow: 0 0 20px rgba(255,190,51,0.2) !important;
        outline: none;
    }
    .profile_section input::placeholder,
    .profile_section textarea::placeholder {
        color: #666;
    }
    .profile_tabs .nav-link.active {
        background: rgba(255,190,51,0.1) !important;
        border-color: #ffbe33 !important;
        color: #ffbe33 !important;
    }
    .profile_tabs .nav-link:hover {
        background: rgba(255,190,51,0.1) !important;
        border-color: #ffbe33 !important;
        color: #ffbe33 !important;
    }
    .address_type_btn:hover {
        border-color: #ffbe33 !important;
        color: #ffbe33 !important;
    }
    input[type="radio"]:checked + .address_type_btn {
        background: rgba(255,190,51,0.1) !important;
        border-color: #ffbe33 !important;
        color: #ffbe33 !important;
    }
    /* Pagination Styling */
    .pagination {
        gap: 8px;
    }
    .pagination .page-item .page-link {
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.1);
        color: #fff;
        border-radius: 8px;
        padding: 10px 16px;
        transition: all 0.3s;
    }
    .pagination .page-item .page-link:hover {
        background: rgba(255,190,51,0.2);
        border-color: #ffbe33;
        color: #ffbe33;
    }
    .pagination .page-item.active .page-link {
        background: linear-gradient(135deg, #ffbe33, #ff9500);
        border-color: #ffbe33;
        color: #222;
        font-weight: 600;
    }
    .pagination .page-item.disabled .page-link {
        background: rgba(255,255,255,0.02);
        border-color: rgba(255,255,255,0.05);
        color: #555;
    }
</style>
@endpush
@endsection
