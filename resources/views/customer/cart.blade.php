@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<h1 style="margin-bottom: 2rem;">Shopping Cart</h1>

@if($cart && $cart->items->count() > 0)
<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>Item</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cart->items as $cartItem)
            <tr>
                <td>{{ $cartItem->item->name }}</td>
                <td>${{ number_format($cartItem->price, 2) }}</td>
                <td>
                    <form action="{{ route('customer.cart.update', $cartItem) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('PUT')
                        <input type="number" name="quantity" value="{{ $cartItem->quantity }}" min="1" max="{{ $cartItem->item->stock }}" style="width: 80px; padding: 0.5rem;">
                        <button type="submit" class="btn btn-primary" style="padding: 0.5rem 1rem;">Update</button>
                    </form>
                </td>
                <td>${{ number_format($cartItem->total, 2) }}</td>
                <td>
                    <form action="{{ route('customer.cart.remove', $cartItem) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" style="padding: 0.5rem 1rem;">Remove</button>
                    </form>
                </td>
            </tr>
            @endforeach
            <tr>
                <td colspan="3" style="text-align: right; font-weight: bold;">Total:</td>
                <td style="font-weight: bold; font-size: 1.2rem; color: #2ecc71;">${{ number_format($cart->total, 2) }}</td>
                <td></td>
            </tr>
        </tbody>
    </table>

    <div style="margin-top: 2rem; display: flex; justify-content: space-between;">
        <form action="{{ route('customer.cart.clear') }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('Clear all items from cart?')">Clear Cart</button>
        </form>
        <a href="{{ route('customer.browse') }}" class="btn btn-primary">Continue Shopping</a>
    </div>
</div>
@else
<div class="card" style="text-align: center; padding: 3rem;">
    <p style="font-size: 1.2rem; margin-bottom: 1rem;">Your cart is empty</p>
    <a href="{{ route('customer.browse') }}" class="btn btn-success">Browse Items</a>
</div>
@endif
@endsection
