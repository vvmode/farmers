@extends('layouts.app')

@section('title', 'Browse Items')

@section('content')
<h1 style="margin-bottom: 2rem;">Browse Items</h1>

<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem;">
    @forelse($items as $item)
    <div class="card">
        @if($item->image)
        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" style="width: 100%; height: 200px; object-fit: cover; border-radius: 4px; margin-bottom: 1rem;">
        @else
        <div style="width: 100%; height: 200px; background-color: #ddd; border-radius: 4px; margin-bottom: 1rem; display: flex; align-items: center; justify-content: center; color: #999;">
            No Image
        </div>
        @endif
        
        <h3 style="margin-bottom: 0.5rem;">{{ $item->name }}</h3>
        <p style="color: #666; margin-bottom: 0.5rem;">{{ Str::limit($item->description, 100) }}</p>
        <p style="font-size: 1.5rem; font-weight: bold; color: #2ecc71; margin-bottom: 0.5rem;">${{ number_format($item->price, 2) }}</p>
        <p style="color: #666; margin-bottom: 1rem;">Sold by: {{ $item->seller->name }}</p>
        <p style="color: #666; margin-bottom: 1rem;">Stock: {{ $item->stock }}</p>
        
        <form action="{{ route('customer.cart.add', $item) }}" method="POST">
            @csrf
            <div style="display: flex; gap: 0.5rem; margin-bottom: 1rem;">
                <input type="number" name="quantity" value="1" min="1" max="{{ $item->stock }}" class="form-control" style="width: 80px;">
                <button type="submit" class="btn btn-success" style="flex: 1;" {{ $item->stock <= 0 ? 'disabled' : '' }}>
                    {{ $item->stock > 0 ? 'Add to Cart' : 'Out of Stock' }}
                </button>
            </div>
        </form>
    </div>
    @empty
    <div class="card" style="grid-column: 1/-1; text-align: center; padding: 3rem;">
        <p>No items available at the moment.</p>
    </div>
    @endforelse
</div>

<div style="margin-top: 2rem;">
    {{ $items->links() }}
</div>
@endsection
