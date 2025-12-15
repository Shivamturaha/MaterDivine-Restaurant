@extends('admin.layouts.app')

@section('title', 'Testimonials')
@section('page-title', 'Testimonials')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>All Testimonials</span>
        <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add Testimonial</a>
    </div>
    <div class="card-body">
        <table class="table">
            <thead><tr><th>Image</th><th>Name</th><th>Designation</th><th>Content</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($testimonials as $testimonial)
                <tr>
                    <td>
                        @if($testimonial->image)
                            <img src="{{ asset('storage/' . $testimonial->image) }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 50%;">
                        @else
                            <div style="width: 50px; height: 50px; background: #eee; border-radius: 50%;"></div>
                        @endif
                    </td>
                    <td>{{ $testimonial->name }}</td>
                    <td>{{ $testimonial->designation ?? '-' }}</td>
                    <td>{{ Str::limit($testimonial->content, 50) }}</td>
                    <td><span class="badge bg-{{ $testimonial->is_active ? 'success' : 'secondary' }}">{{ $testimonial->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td>
                        <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted">No testimonials found.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $testimonials->links() }}
    </div>
</div>
@endsection
