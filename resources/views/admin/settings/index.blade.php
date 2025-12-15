@extends('admin.layouts.app')

@section('title', 'Settings')
@section('page-title', 'Site Settings')

@section('content')
<div class="card" style="max-width: 700px;">
    <div class="card-body">
        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">Site Name</label>
                <input type="text" name="site_name" class="form-control" value="{{ $settings['site_name'] }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Logo</label>
                <input type="file" name="site_logo" class="form-control" accept="image/*">
                @if($settings['site_logo'])
                    <small class="text-muted">Current: <img src="{{ asset('storage/' . $settings['site_logo']) }}" style="height: 40px;"></small>
                @endif
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Contact Phone</label>
                    <input type="text" name="contact_phone" class="form-control" value="{{ $settings['contact_phone'] }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Contact Email</label>
                    <input type="email" name="contact_email" class="form-control" value="{{ $settings['contact_email'] }}">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Address</label>
                <input type="text" name="contact_address" class="form-control" value="{{ $settings['contact_address'] }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Opening Hours</label>
                <input type="text" name="opening_hours" class="form-control" value="{{ $settings['opening_hours'] }}">
            </div>
            <hr>
            <h6>Social Links</h6>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Facebook</label>
                    <input type="url" name="facebook" class="form-control" value="{{ $settings['facebook'] }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Twitter</label>
                    <input type="url" name="twitter" class="form-control" value="{{ $settings['twitter'] }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Instagram</label>
                    <input type="url" name="instagram" class="form-control" value="{{ $settings['instagram'] }}">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Save Settings</button>
        </form>
    </div>
</div>
@endsection
