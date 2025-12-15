@extends('layouts.app')

@section('title', 'Feane - Fast Food Restaurant')

@section('content')
<div class="hero_area">
  <div class="bg-box">
    <img src="{{ asset('assets/images/hero-bg.jpg') }}" alt="">
  </div>

  @include('partials.header')

  <!-- slider section -->
  <section class="slider_section">
    <div id="customCarousel1" class="carousel slide" data-ride="carousel">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <div class="container">
            <div class="row">
              <div class="col-md-7 col-lg-6">
                <div class="detail-box">
                  <h1>Fast Food Restaurant</h1>
                  <p>
                    Doloremque, itaque aperiam facilis rerum, commodi, temporibus sapiente ad mollitia laborum quam quisquam esse error unde. Tempora ex doloremque, labore, sunt repellat dolore, iste magni quos nihil ducimus libero ipsam.
                  </p>
                  <div class="btn-box">
                    <a href="javascript:void(0)" class="btn1" onclick="handleOrderNow()">Order Now</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="carousel-item">
          <div class="container">
            <div class="row">
              <div class="col-md-7 col-lg-6">
                <div class="detail-box">
                  <h1>Fast Food Restaurant</h1>
                  <p>
                    Doloremque, itaque aperiam facilis rerum, commodi, temporibus sapiente ad mollitia laborum quam quisquam esse error unde. Tempora ex doloremque, labore, sunt repellat dolore, iste magni quos nihil ducimus libero ipsam.
                  </p>
                  <div class="btn-box">
                    <a href="javascript:void(0)" class="btn1" onclick="handleOrderNow()">Order Now</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="carousel-item">
          <div class="container">
            <div class="row">
              <div class="col-md-7 col-lg-6">
                <div class="detail-box">
                  <h1>Fast Food Restaurant</h1>
                  <p>
                    Doloremque, itaque aperiam facilis rerum, commodi, temporibus sapiente ad mollitia laborum quam quisquam esse error unde. Tempora ex doloremque, labore, sunt repellat dolore, iste magni quos nihil ducimus libero ipsam.
                  </p>
                  <div class="btn-box">
                    <a href="javascript:void(0)" class="btn1" onclick="handleOrderNow()">Order Now</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="container">
        <ol class="carousel-indicators">
          <li data-target="#customCarousel1" data-slide-to="0" class="active"></li>
          <li data-target="#customCarousel1" data-slide-to="1"></li>
          <li data-target="#customCarousel1" data-slide-to="2"></li>
        </ol>
      </div>
    </div>
  </section>
  <!-- end slider section -->
</div>

<!-- offer section -->
<section class="offer_section layout_padding-bottom">
  <div class="offer_container">
    <div class="container">
      <div class="row">
        <div class="col-md-6">
          <div class="box">
            <div class="img-box">
              <img src="{{ asset('assets/images/o1.jpg') }}" alt="">
            </div>
            <div class="detail-box">
              <h5>Tasty Thursdays</h5>
              <h6><span>20%</span> Off</h6>
              <a href="javascript:void(0)" onclick="handleOrderNow()">
                Order Now 
                <svg version="1.1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 456.029 456.029" style="enable-background:new 0 0 456.029 456.029;">
                  <g><g><path d="M345.6,338.862c-29.184,0-53.248,23.552-53.248,53.248c0,29.184,23.552,53.248,53.248,53.248 c29.184,0,53.248-23.552,53.248-53.248C398.336,362.926,374.784,338.862,345.6,338.862z" /></g></g>
                  <g><g><path d="M439.296,84.91c-1.024,0-2.56-0.512-4.096-0.512H112.64l-5.12-34.304C104.448,27.566,84.992,10.67,61.952,10.67H20.48 C9.216,10.67,0,19.886,0,31.15c0,11.264,9.216,20.48,20.48,20.48h41.472c2.56,0,4.608,2.048,5.12,4.608l31.744,216.064 c4.096,27.136,27.648,47.616,55.296,47.616h212.992c26.624,0,49.664-18.944,55.296-45.056l33.28-166.4 C457.728,97.71,450.56,86.958,439.296,84.91z" /></g></g>
                  <g><g><path d="M215.04,389.55c-1.024-28.16-24.576-50.688-52.736-50.688c-29.696,1.536-52.224,26.112-51.2,55.296 c1.024,28.16,24.064,50.688,52.224,50.688h1.024C193.536,443.31,216.576,418.734,215.04,389.55z" /></g></g>
                </svg>
              </a>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="box">
            <div class="img-box">
              <img src="{{ asset('assets/images/o2.jpg') }}" alt="">
            </div>
            <div class="detail-box">
              <h5>Pizza Days</h5>
              <h6><span>15%</span> Off</h6>
              <a href="javascript:void(0)" onclick="handleOrderNow()">
                Order Now 
                <svg version="1.1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 456.029 456.029" style="enable-background:new 0 0 456.029 456.029;">
                  <g><g><path d="M345.6,338.862c-29.184,0-53.248,23.552-53.248,53.248c0,29.184,23.552,53.248,53.248,53.248 c29.184,0,53.248-23.552,53.248-53.248C398.336,362.926,374.784,338.862,345.6,338.862z" /></g></g>
                  <g><g><path d="M439.296,84.91c-1.024,0-2.56-0.512-4.096-0.512H112.64l-5.12-34.304C104.448,27.566,84.992,10.67,61.952,10.67H20.48 C9.216,10.67,0,19.886,0,31.15c0,11.264,9.216,20.48,20.48,20.48h41.472c2.56,0,4.608,2.048,5.12,4.608l31.744,216.064 c4.096,27.136,27.648,47.616,55.296,47.616h212.992c26.624,0,49.664-18.944,55.296-45.056l33.28-166.4 C457.728,97.71,450.56,86.958,439.296,84.91z" /></g></g>
                  <g><g><path d="M215.04,389.55c-1.024-28.16-24.576-50.688-52.736-50.688c-29.696,1.536-52.224,26.112-51.2,55.296 c1.024,28.16,24.064,50.688,52.224,50.688h1.024C193.536,443.31,216.576,418.734,215.04,389.55z" /></g></g>
                </svg>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- end offer section -->

<!-- food section -->
<section class="food_section layout_padding-bottom">
  <div class="container">
    <div class="heading_container heading_center">
      <h2>Our Menu</h2>
    </div>

    <ul class="filters_menu">
      <li class="active" data-filter="*">All</li>
      @foreach($categories as $category)
        <li data-filter=".{{ $category->slug }}">{{ $category->name }}</li>
      @endforeach
    </ul>

    <div class="filters-content">
      <div class="row grid">
        @forelse($menuItems as $item)
        <div class="col-sm-6 col-lg-4 all {{ $item->category->slug ?? '' }}">
          <div class="box">
            <div>
              <div class="img-box">
                @if($item->image)
                  <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}">
                @else
                  <img src="{{ asset('assets/images/f1.png') }}" alt="{{ $item->name }}">
                @endif
              </div>
              <div class="detail-box">
                <h5>{{ $item->name }}</h5>
                <p>{{ Str::limit($item->description, 80) }}</p>
                <div class="options">
                  <h6>₹{{ number_format($item->price, 2) }}</h6>
                  <a href="javascript:void(0)" onclick="addToCart({{ $item->id }})" title="Add to Cart">
                    <svg version="1.1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 456.029 456.029" style="enable-background:new 0 0 456.029 456.029;">
                      <g><g><path d="M345.6,338.862c-29.184,0-53.248,23.552-53.248,53.248c0,29.184,23.552,53.248,53.248,53.248 c29.184,0,53.248-23.552,53.248-53.248C398.336,362.926,374.784,338.862,345.6,338.862z" /></g></g>
                      <g><g><path d="M439.296,84.91c-1.024,0-2.56-0.512-4.096-0.512H112.64l-5.12-34.304C104.448,27.566,84.992,10.67,61.952,10.67H20.48 C9.216,10.67,0,19.886,0,31.15c0,11.264,9.216,20.48,20.48,20.48h41.472c2.56,0,4.608,2.048,5.12,4.608l31.744,216.064 c4.096,27.136,27.648,47.616,55.296,47.616h212.992c26.624,0,49.664-18.944,55.296-45.056l33.28-166.4 C457.728,97.71,450.56,86.958,439.296,84.91z" /></g></g>
                      <g><g><path d="M215.04,389.55c-1.024-28.16-24.576-50.688-52.736-50.688c-29.696,1.536-52.224,26.112-51.2,55.296 c1.024,28.16,24.064,50.688,52.224,50.688h1.024C193.536,443.31,216.576,418.734,215.04,389.55z" /></g></g>
                    </svg>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
        @empty
        <div class="col-12 text-center">
          <p>No menu items available yet.</p>
        </div>
        @endforelse
      </div>
    </div>
    <div class="btn-box">
      <a href="{{ route('menu') }}">View More</a>
    </div>
  </div>
</section>
<!-- end food section -->

<!-- about section -->
<section class="about_section layout_padding">
  <div class="container">
    <div class="row">
      <div class="col-md-6">
        <div class="img-box">
          <img src="{{ asset('assets/images/about-img.png') }}" alt="">
        </div>
      </div>
      <div class="col-md-6">
        <div class="detail-box">
          <div class="heading_container">
            <h2>We Are Feane</h2>
          </div>
          <p>
            There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isn't anything embarrassing hidden in the middle of text. All
          </p>
          <a href="{{ route('about') }}">Read More</a>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- end about section -->

<!-- book section -->
<section class="book_section layout_padding" id="book_section">
  <div class="container">
    <div class="heading_container">
      <h2>Book A Table</h2>
    </div>
    
    @if(session('booking_success'))
      <div class="alert" style="background: rgba(40,167,69,0.2); border: 1px solid #28a745; color: #28a745; border-radius: 10px; padding: 15px; margin-bottom: 20px;">
        <i class="fa fa-check-circle mr-2"></i>{{ session('booking_success') }}
      </div>
    @endif

    @if($errors->any())
      <div class="alert" style="background: rgba(220,53,69,0.2); border: 1px solid #dc3545; color: #dc3545; border-radius: 10px; padding: 15px; margin-bottom: 20px;">
        <i class="fa fa-exclamation-circle mr-2"></i>
        @foreach($errors->all() as $error)
          <div>{{ $error }}</div>
        @endforeach
      </div>
    @endif

    <div class="row">
      <div class="col-md-6">
        <div class="form_container">
          <form action="{{ route('booking.store') }}" method="POST">
            @csrf
            <input type="hidden" name="from_home" value="1">
            <div>
              <input type="text" class="form-control" name="name" placeholder="Your Name" value="{{ old('name') }}" required />
            </div>
            <div>
              <input type="text" class="form-control" name="phone" placeholder="Phone Number" value="{{ old('phone') }}" required />
            </div>
            <div>
              <input type="email" class="form-control" name="email" placeholder="Your Email" value="{{ old('email') }}" required />
            </div>
            <div>
              <select class="form-control nice-select wide" name="persons" required>
                <option value="" disabled {{ old('persons') ? '' : 'selected' }}>How many persons?</option>
                @for($i = 1; $i <= 10; $i++)
                  <option value="{{ $i }}" {{ old('persons') == $i ? 'selected' : '' }}>{{ $i }} {{ $i == 1 ? 'Person' : 'Persons' }}</option>
                @endfor
              </select>
            </div>
            <div class="row">
              <div class="col-6">
                <input type="date" class="form-control" name="date" value="{{ old('date') }}" min="{{ date('Y-m-d') }}" required>
              </div>
              <div class="col-6">
                <select class="form-control nice-select wide" name="time" required>
                  <option value="" disabled {{ old('time') ? '' : 'selected' }}>Select Time</option>
                  <option value="12:00" {{ old('time') == '12:00' ? 'selected' : '' }}>12:00 PM</option>
                  <option value="13:00" {{ old('time') == '13:00' ? 'selected' : '' }}>1:00 PM</option>
                  <option value="14:00" {{ old('time') == '14:00' ? 'selected' : '' }}>2:00 PM</option>
                  <option value="18:00" {{ old('time') == '18:00' ? 'selected' : '' }}>6:00 PM</option>
                  <option value="19:00" {{ old('time') == '19:00' ? 'selected' : '' }}>7:00 PM</option>
                  <option value="20:00" {{ old('time') == '20:00' ? 'selected' : '' }}>8:00 PM</option>
                  <option value="21:00" {{ old('time') == '21:00' ? 'selected' : '' }}>9:00 PM</option>
                </select>
              </div>
            </div>
            <div class="btn_box">
              <button type="submit">Book Now</button>
            </div>
          </form>
        </div>
      </div>
      <div class="col-md-6">
        <div class="map_container">
          <div id="googleMap"></div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- end book section -->

<!-- client section -->
<section class="client_section layout_padding-bottom">
  <div class="container">
    <div class="heading_container heading_center psudo_white_primary mb_45">
      <h2>What Says Our Customers</h2>
    </div>
    <div class="carousel-wrap">
      <div class="owl-carousel client_owl-carousel">
        @forelse($testimonials as $testimonial)
        <div class="item">
          <div class="box">
            <div class="detail-box">
              <p>{{ $testimonial->content }}</p>
              <h6>{{ $testimonial->name }}</h6>
              <p>{{ $testimonial->designation ?? '' }}</p>
            </div>
            <div class="img-box">
              @if($testimonial->image)
                <img src="{{ asset('storage/' . $testimonial->image) }}" alt="" class="box-img">
              @else
                <img src="{{ asset('assets/images/client1.jpg') }}" alt="" class="box-img">
              @endif
            </div>
          </div>
        </div>
        @empty
        <div class="item">
          <div class="box">
            <div class="detail-box">
              <p>Great food and amazing service! Highly recommended.</p>
              <h6>Happy Customer</h6>
              <p>Food Lover</p>
            </div>
            <div class="img-box">
              <img src="{{ asset('assets/images/client1.jpg') }}" alt="" class="box-img">
            </div>
          </div>
        </div>
        @endforelse
      </div>
    </div>
  </div>
</section>
<!-- end client section -->
@endsection
