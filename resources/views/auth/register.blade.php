@extends('layouts.app')

@section('title', 'Register - Feane')

@section('body-class', 'class="sub_page"')

@section('content')
@include('partials.header')

<section class="auth_section" style="min-height: 100vh; background: linear-gradient(135deg, #1f1f2e 0%, #222831 50%, #1a1a2e 100%); padding: 120px 0 60px;">
    <div class="container">
        <div class="row justify-content-center align-items-center">
            <div class="col-lg-6 col-md-8">
                <div class="auth_card" style="background: rgba(34, 40, 49, 0.95); border-radius: 20px; padding: 50px 40px; box-shadow: 0 20px 60px rgba(0,0,0,0.4); border: 1px solid rgba(255,190,51,0.1);">
                    
                    <!-- Logo/Icon -->
                    <div class="text-center mb-4">
                        <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #ffbe33, #ff9500); border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; box-shadow: 0 10px 30px rgba(255,190,51,0.3);">
                            <i class="fa fa-user-plus" style="font-size: 32px; color: #222;"></i>
                        </div>
                        <h2 style="font-family: 'Dancing Script', cursive; font-size: 42px; color: #fff; margin-bottom: 5px;">Join Feane</h2>
                        <p style="color: #888; font-size: 14px;">Create your account and start ordering</p>
                    </div>

                    @if($errors->any())
                        <div class="alert" style="background: rgba(220,53,69,0.2); border: 1px solid #dc3545; color: #dc3545; border-radius: 10px; padding: 12px 15px;">
                            <i class="fa fa-exclamation-circle mr-2"></i>{{ $errors->first() }}
                        </div>
                    @endif
                    
                    <form action="{{ route('register') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-4">
                                    <label style="color: #ffbe33; font-size: 13px; font-weight: 600; margin-bottom: 8px; display: block;">
                                        <i class="fa fa-user mr-2"></i>Full Name
                                    </label>
                                    <input type="text" name="name" class="form-control" 
                                           placeholder="John Doe" value="{{ old('name') }}" required
                                           style="background: rgba(255,255,255,0.05); border: 2px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 15px 20px; color: #fff; font-size: 15px;">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-4">
                                    <label style="color: #ffbe33; font-size: 13px; font-weight: 600; margin-bottom: 8px; display: block;">
                                        <i class="fa fa-phone mr-2"></i>Phone <span style="color: #666;">(Optional)</span>
                                    </label>
                                    <input type="text" name="phone" class="form-control" 
                                           placeholder="+91 98765 43210" value="{{ old('phone') }}"
                                           style="background: rgba(255,255,255,0.05); border: 2px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 15px 20px; color: #fff; font-size: 15px;">
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group mb-4">
                            <label style="color: #ffbe33; font-size: 13px; font-weight: 600; margin-bottom: 8px; display: block;">
                                <i class="fa fa-envelope mr-2"></i>Email Address
                            </label>
                            <input type="email" name="email" class="form-control" 
                                   placeholder="your@email.com" value="{{ old('email') }}" required
                                   style="background: rgba(255,255,255,0.05); border: 2px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 15px 20px; color: #fff; font-size: 15px;">
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-4">
                                    <label style="color: #ffbe33; font-size: 13px; font-weight: 600; margin-bottom: 8px; display: block;">
                                        <i class="fa fa-lock mr-2"></i>Password
                                    </label>
                                    <input type="password" name="password" class="form-control" 
                                           placeholder="Min 6 characters" required
                                           style="background: rgba(255,255,255,0.05); border: 2px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 15px 20px; color: #fff; font-size: 15px;">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-4">
                                    <label style="color: #ffbe33; font-size: 13px; font-weight: 600; margin-bottom: 8px; display: block;">
                                        <i class="fa fa-check-circle mr-2"></i>Confirm Password
                                    </label>
                                    <input type="password" name="password_confirmation" class="form-control" 
                                           placeholder="Repeat password" required
                                           style="background: rgba(255,255,255,0.05); border: 2px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 15px 20px; color: #fff; font-size: 15px;">
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label style="color: #aaa; font-size: 14px; cursor: pointer; display: flex; align-items: flex-start;">
                                <input type="checkbox" required style="width: 18px; height: 18px; margin-right: 10px; margin-top: 2px; accent-color: #ffbe33;">
                                <span>I agree to the <a href="#" style="color: #ffbe33;">Terms of Service</a> and <a href="#" style="color: #ffbe33;">Privacy Policy</a></span>
                            </label>
                        </div>
                        
                        <button type="submit" style="width: 100%; background: linear-gradient(135deg, #ffbe33, #ff9500); border: none; border-radius: 12px; padding: 16px; color: #222; font-size: 16px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; cursor: pointer; transition: all 0.3s; box-shadow: 0 10px 30px rgba(255,190,51,0.3);">
                            <i class="fa fa-user-plus mr-2"></i>Create Account
                        </button>
                    </form>
                    
                    <div class="text-center mt-4" style="padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.1);">
                        <p style="color: #888; margin: 0;">
                            Already have an account? 
                            <a href="{{ route('login') }}" style="color: #ffbe33; font-weight: 600; text-decoration: none;">Sign In</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@push('styles')
<style>
    .auth_section input:focus {
        border-color: #ffbe33 !important;
        box-shadow: 0 0 20px rgba(255,190,51,0.2) !important;
        outline: none;
    }
    .auth_section button[type="submit"]:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 40px rgba(255,190,51,0.4);
    }
    .auth_section input::placeholder {
        color: #666;
    }
</style>
@endpush
@endsection
