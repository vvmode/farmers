@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<h1 style="margin-bottom: 2rem;">Admin Dashboard</h1>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
    <div class="card" style="text-align: center;">
        <h3 style="color: #3498db;">Total Users</h3>
        <p style="font-size: 3rem; font-weight: bold; margin: 1rem 0;">{{ $totalUsers }}</p>
    </div>

    <div class="card" style="text-align: center;">
        <h3 style="color: #2ecc71;">Sellers</h3>
        <p style="font-size: 3rem; font-weight: bold; margin: 1rem 0;">{{ $totalSellers }}</p>
    </div>

    <div class="card" style="text-align: center;">
        <h3 style="color: #9b59b6;">Customers</h3>
        <p style="font-size: 3rem; font-weight: bold; margin: 1rem 0;">{{ $totalCustomers }}</p>
    </div>

    <div class="card" style="text-align: center;">
        <h3 style="color: #e67e22;">Total Items</h3>
        <p style="font-size: 3rem; font-weight: bold; margin: 1rem 0;">{{ $totalItems }}</p>
    </div>

    <div class="card" style="text-align: center;">
        <h3 style="color: #e74c3c;">Total Invoices</h3>
        <p style="font-size: 3rem; font-weight: bold; margin: 1rem 0;">{{ $totalInvoices }}</p>
    </div>
</div>

<div class="card" style="margin-top: 2rem;">
    <h2 style="margin-bottom: 1rem;">Quick Actions</h2>
    <div style="display: flex; gap: 1rem;">
        <a href="{{ route('admin.users') }}" class="btn btn-primary">Manage Users</a>
        <a href="{{ route('admin.users.create') }}" class="btn btn-success">Create New User</a>
    </div>
</div>
@endsection
