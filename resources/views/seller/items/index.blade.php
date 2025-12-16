@extends('layouts.app')

@section('title', 'My Items')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1>My Items</h1>
    <a href="{{ route('seller.items.create') }}" class="btn btn-success">Add New Item</a>
</div>

<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
            <tr>
                <td>{{ $item->name }}</td>
                <td>${{ number_format($item->price, 2) }}</td>
                <td>{{ $item->stock }}</td>
                <td>
                    <span style="padding: 0.25rem 0.75rem; border-radius: 4px; font-size: 0.875rem; 
                        {{ $item->is_active ? 'background-color: #2ecc71;' : 'background-color: #e74c3c;' }} 
                        color: white;">
                        {{ $item->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('seller.items.show', $item) }}" class="btn btn-primary" style="padding: 0.5rem 1rem; margin-right: 0.5rem;">View</a>
                    <a href="{{ route('seller.items.edit', $item) }}" class="btn btn-success" style="padding: 0.5rem 1rem; margin-right: 0.5rem;">Edit</a>
                    <form action="{{ route('seller.items.destroy', $item) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" style="padding: 0.5rem 1rem;" onclick="return confirm('Delete this item?')">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; padding: 2rem;">No items found. <a href="{{ route('seller.items.create') }}">Add your first item</a></td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 1rem;">
        {{ $items->links() }}
    </div>
</div>
@endsection
