@extends('layouts.app')

@section('title', 'Book a Table - Feane')

@section('body-class', 'class="sub_page"')

@section('content')
@include('partials.header')

<!-- book section -->
<section class="book_section layout_padding">
  <div class="container">
    <div class="heading_container">
      <h2>Book A Table</h2>
    </div>

    @if(session('success'))
      <div class="alert" style="background: rgba(40,167,69,0.2); border: 1px solid #28a745; color: #28a745; border-radius: 10px; padding: 15px; margin-bottom: 20px;">
        <i class="fa fa-check-circle mr-2"></i>{{ session('success') }}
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
            <div>
              <textarea class="form-control" name="notes" rows="3" placeholder="Special requests or notes (optional)">{{ old('notes') }}</textarea>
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

@push('scripts')
<script>
  function myMap() {
    var mapProp = {
      center: new google.maps.LatLng(40.712775, -74.005973),
      zoom: 18,
    };
    var map = new google.maps.Map(document.getElementById("googleMap"), mapProp);
  }
</script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCh39n5U-4IoWpsVGUHWdqB6puEkhRLdmI&callback=myMap"></script>
@endpush
@endsection
