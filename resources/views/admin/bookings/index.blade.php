@extends('admin.layouts.app')

@section('title', 'Bookings')
@section('page-title', 'Table Bookings')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-calendar-alt me-2" style="color: #ffbe33;"></i>All Bookings</span>
        <span class="badge bg-warning text-dark">{{ $bookings->where('status', 'pending')->count() }} Pending</span>
    </div>
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Guest</th>
                    <th>Contact</th>
                    <th>Persons</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #43e97b, #38f9d7); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #222; font-weight: 600;">
                                {{ substr($booking->name, 0, 1) }}
                            </div>
                            <span style="font-weight: 500;">{{ $booking->name }}</span>
                        </div>
                    </td>
                    <td>
                        <div style="font-size: 13px;">
                            <div><i class="fas fa-phone me-1" style="color: #666;"></i>{{ $booking->phone }}</div>
                            <div><i class="fas fa-envelope me-1" style="color: #666;"></i>{{ $booking->email }}</div>
                        </div>
                    </td>
                    <td>
                        <span style="background: rgba(255,190,51,0.1); color: #ffbe33; padding: 5px 12px; border-radius: 8px;">
                            <i class="fas fa-users me-1"></i>{{ $booking->persons }}
                        </span>
                    </td>
                    <td>
                        <div style="color: #fff;">{{ $booking->booking_date->format('M d, Y') }}</div>
                        <small style="color: #666;">{{ $booking->booking_time ?? 'Evening' }}</small>
                    </td>
                    <td>
                        @php
                            $statusConfig = [
                                'pending' => ['bg' => 'rgba(255,193,7,0.15)', 'color' => '#ffc107', 'icon' => 'clock'],
                                'confirmed' => ['bg' => 'rgba(40,167,69,0.15)', 'color' => '#28a745', 'icon' => 'check-circle'],
                                'cancelled' => ['bg' => 'rgba(220,53,69,0.15)', 'color' => '#dc3545', 'icon' => 'times-circle']
                            ];
                            $currentStatus = $statusConfig[$booking->status] ?? $statusConfig['pending'];
                        @endphp
                        <div class="dropdown">
                            <button class="btn btn-sm dropdown-toggle status-badge" type="button" data-bs-toggle="dropdown" 
                                    style="background: {{ $currentStatus['bg'] }}; color: {{ $currentStatus['color'] }}; border: 1px solid {{ $currentStatus['color'] }}30; border-radius: 20px; padding: 6px 15px; font-weight: 600; font-size: 12px;">
                                <i class="fas fa-{{ $currentStatus['icon'] }} me-1"></i>{{ ucfirst($booking->status) }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-dark" style="background: #1a1a2e; border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 8px; min-width: 160px;">
                                @foreach(['pending', 'confirmed', 'cancelled'] as $status)
                                    <li>
                                        <form action="{{ route('admin.bookings.status', $booking) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="{{ $status }}">
                                            <button type="submit" class="dropdown-item d-flex align-items-center {{ $booking->status == $status ? 'active' : '' }}" 
                                                    style="border-radius: 8px; padding: 10px 12px; color: {{ $statusConfig[$status]['color'] }}; {{ $booking->status == $status ? 'background: ' . $statusConfig[$status]['bg'] . ';' : '' }}">
                                                <i class="fas fa-{{ $statusConfig[$status]['icon'] }} me-2"></i>
                                                {{ ucfirst($status) }}
                                                @if($booking->status == $status)
                                                    <i class="fas fa-check ms-auto"></i>
                                                @endif
                                            </button>
                                        </form>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-sm" style="background: rgba(79,172,254,0.1); color: #4facfe; border-radius: 8px;">
                                <i class="fas fa-eye"></i>
                            </a>
                            <form action="{{ route('admin.bookings.destroy', $booking) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this booking?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm" style="background: rgba(220,53,69,0.1); color: #dc3545; border-radius: 8px;">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <i class="fas fa-calendar-alt" style="font-size: 40px; color: #444; margin-bottom: 15px;"></i>
                        <p style="color: #666; margin: 0;">No bookings yet</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@if($bookings->hasPages())
<div class="d-flex justify-content-between align-items-center mt-4">
    <div style="color: #888; font-size: 14px;">
        Showing {{ $bookings->firstItem() }} to {{ $bookings->lastItem() }} of {{ $bookings->total() }} bookings
    </div>
    <nav>
        <ul class="pagination mb-0">
            {{-- Previous Page Link --}}
            @if ($bookings->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link" style="background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1); color: #555;">&laquo;</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $bookings->previousPageUrl() }}" style="background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1); color: #fff;">&laquo;</a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($bookings->getUrlRange(1, $bookings->lastPage()) as $page => $url)
                @if ($page == $bookings->currentPage())
                    <li class="page-item active">
                        <span class="page-link" style="background: linear-gradient(135deg, #ffbe33, #ff9500); border-color: #ffbe33; color: #222; font-weight: 600;">{{ $page }}</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $url }}" style="background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1); color: #fff;">{{ $page }}</a>
                    </li>
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($bookings->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $bookings->nextPageUrl() }}" style="background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1); color: #fff;">&raquo;</a>
                </li>
            @else
                <li class="page-item disabled">
                    <span class="page-link" style="background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1); color: #555;">&raquo;</span>
                </li>
            @endif
        </ul>
    </nav>
</div>
@endif

<style>
.pagination .page-link:hover {
    background: rgba(255,190,51,0.2) !important;
    border-color: #ffbe33 !important;
    color: #ffbe33 !important;
}
.status-badge {
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}
.status-badge:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
}
.status-badge::after {
    margin-left: 8px !important;
}
.dropdown-menu-dark .dropdown-item {
    transition: all 0.2s ease;
}
.dropdown-menu-dark .dropdown-item:hover {
    background: rgba(255,255,255,0.1) !important;
    transform: translateX(5px);
}
.dropdown-menu-dark .dropdown-item.active {
    font-weight: 600;
}
</style>
@endsection
