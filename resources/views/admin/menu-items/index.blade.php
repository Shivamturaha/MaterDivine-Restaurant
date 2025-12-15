@extends('admin.layouts.app')

@section('title', 'Menu Items')
@section('page-title', 'Menu Items')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-hamburger me-2" style="color: #ffbe33;"></i>All Menu Items</span>
        <a href="{{ route('admin.menu-items.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i> Add Menu Item
        </a>
    </div>
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($menuItems as $item)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            @if($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" 
                                     style="width: 55px; height: 55px; object-fit: cover; border-radius: 12px; border: 2px solid rgba(255,190,51,0.2);">
                            @else
                                <div style="width: 55px; height: 55px; background: linear-gradient(135deg, #f093fb, #f5576c); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-utensils" style="color: #fff; font-size: 20px;"></i>
                                </div>
                            @endif
                            <div>
                                <div style="font-weight: 600; color: #fff;">{{ $item->name }}</div>
                                @if($item->description)
                                    <small style="color: #666;">{{ Str::limit($item->description, 40) }}</small>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td>
                        <span style="background: rgba(102,126,234,0.15); color: #667eea; padding: 6px 12px; border-radius: 8px; font-size: 13px;">
                            {{ $item->category->name }}
                        </span>
                    </td>
                    <td>
                        <span style="color: #ffbe33; font-weight: 700; font-size: 16px;">₹{{ number_format($item->price, 2) }}</span>
                    </td>
                    <td>
                        <span class="badge bg-{{ $item->is_active ? 'success' : 'secondary' }}">
                            {{ $item->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.menu-items.edit', $item) }}" class="btn btn-sm" style="background: rgba(255,190,51,0.1); color: #ffbe33; border-radius: 8px;">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.menu-items.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this item?')">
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
                    <td colspan="5" class="text-center py-5">
                        <i class="fas fa-hamburger" style="font-size: 40px; color: #444; margin-bottom: 15px;"></i>
                        <p style="color: #666; margin: 0;">No menu items found</p>
                        <a href="{{ route('admin.menu-items.create') }}" class="btn btn-primary btn-sm mt-3">
                            <i class="fas fa-plus me-1"></i> Add First Item
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@if($menuItems->hasPages())
<div class="mt-4">{{ $menuItems->links() }}</div>
@endif
@endsection
