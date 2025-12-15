@extends('admin.layouts.app')

@section('title', 'Categories')
@section('page-title', 'Categories')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-layer-group me-2" style="color: #ffbe33;"></i>All Categories</span>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i> Add Category
        </a>
    </div>
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Category</th>
                    <th>Slug</th>
                    <th>Menu Items</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                <tr>
                    <td>{{ $category->id }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-utensils" style="color: #fff;"></i>
                            </div>
                            <span style="font-weight: 500;">{{ $category->name }}</span>
                        </div>
                    </td>
                    <td><code style="background: rgba(255,190,51,0.1); color: #ffbe33; padding: 4px 10px; border-radius: 5px;">{{ $category->slug }}</code></td>
                    <td>
                        <span style="background: rgba(255,255,255,0.05); padding: 5px 12px; border-radius: 8px;">
                            {{ $category->menu_items_count }} items
                        </span>
                    </td>
                    <td>
                        <span class="badge bg-{{ $category->is_active ? 'success' : 'secondary' }}">
                            {{ $category->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm" style="background: rgba(255,190,51,0.1); color: #ffbe33; border-radius: 8px;">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this category?')">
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
                        <i class="fas fa-layer-group" style="font-size: 40px; color: #444; margin-bottom: 15px;"></i>
                        <p style="color: #666; margin: 0;">No categories found</p>
                        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm mt-3">
                            <i class="fas fa-plus me-1"></i> Add First Category
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@if($categories->hasPages())
<div class="mt-4">{{ $categories->links() }}</div>
@endif
@endsection
