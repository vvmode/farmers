@extends('layouts.app')

@section('title', 'Customer Dashboard')

@section('content')
<h1 style="margin-bottom: 2rem;">Customer Dashboard</h1>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
    <div class="card" style="text-align: center;">
        <h3 style="color: #3498db;">Cart Items</h3>
        <p style="font-size: 3rem; font-weight: bold; margin: 1rem 0;">{{ $cartItems }}</p>
        <a href="{{ route('customer.cart') }}" class="btn btn-primary">View Cart</a>
    </div>

    <div class="card" style="text-align: center;">
        <h3 style="color: #2ecc71;">Quotations</h3>
        <p style="font-size: 3rem; font-weight: bold; margin: 1rem 0;">{{ $quotations }}</p>
        <a href="{{ route('customer.quotations') }}" class="btn btn-primary">View Quotations</a>
    </div>

    <div class="card" style="text-align: center;">
        <h3 style="color: #9b59b6;">Invoices</h3>
        <p style="font-size: 3rem; font-weight: bold; margin: 1rem 0;">{{ $invoices }}</p>
        <a href="{{ route('customer.invoices') }}" class="btn btn-primary">View Invoices</a>
    </div>
</div>

<div class="card" style="margin-top: 2rem;">
    <h2 style="margin-bottom: 1rem;">Quick Actions</h2>
    <div style="display: flex; gap: 1rem;">
        <a href="{{ route('customer.browse') }}" class="btn btn-success">Browse Items</a>
        <a href="{{ route('customer.cart') }}" class="btn btn-primary">Go to Cart</a>
    </div>
</div>
@endsection
