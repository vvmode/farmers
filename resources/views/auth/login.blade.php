@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div style="max-width: 400px; margin: 4rem auto;">
    <div class="card">
        <h2 style="text-align: center; margin-bottom: 2rem;">Login to Farmers Portal</h2>
        
        <form action="{{ route('login') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
        </form>
    </div>

    <div style="margin-top: 1rem; text-align: center; color: #666;">
        <p><strong>Demo Accounts:</strong></p>
        <p>Admin: admin@example.com</p>
        <p>Seller: seller@example.com</p>
        <p>Customer: customer@example.com</p>
        <p>Password: password</p>
    </div>
</div>
@endsection
