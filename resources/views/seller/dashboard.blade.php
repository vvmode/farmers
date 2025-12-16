@extends('layouts.app')

@section('title', 'Seller Dashboard')

@section('content')
<h1 style="margin-bottom: 2rem;">Seller Dashboard</h1>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
    <div class="card" style="text-align: center;">
        <h3 style="color: #3498db;">Total Items</h3>
        <p style="font-size: 3rem; font-weight: bold; margin: 1rem 0;">{{ $totalItems }}</p>
        <a href="{{ route('seller.items.index') }}" class="btn btn-primary">Manage Items</a>
    </div>

    <div class="card" style="text-align: center;">
        <h3 style="color: #2ecc71;">Quotations</h3>
        <p style="font-size: 3rem; font-weight: bold; margin: 1rem 0;">{{ $totalQuotations }}</p>
        <small style="color: #e67e22;">{{ $pendingQuotations }} pending</small>
        <div style="margin-top: 1rem;">
            <a href="{{ route('seller.quotations.index') }}" class="btn btn-primary">View Quotations</a>
        </div>
    </div>

    <div class="card" style="text-align: center;">
        <h3 style="color: #9b59b6;">Invoices</h3>
        <p style="font-size: 3rem; font-weight: bold; margin: 1rem 0;">{{ $totalInvoices }}</p>
        <a href="{{ route('seller.invoices.index') }}" class="btn btn-primary">View Invoices</a>
    </div>
</div>

<div class="card" style="margin-top: 2rem;">
    <h2 style="margin-bottom: 1rem;">Quick Actions</h2>
    <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
        <a href="{{ route('seller.items.create') }}" class="btn btn-success">Add New Item</a>
        <a href="{{ route('seller.quotations.create') }}" class="btn btn-success">Create Quotation</a>
        <a href="{{ route('seller.invoices.create') }}" class="btn btn-success">Create Invoice</a>
    </div>
</div>
@endsection
