@extends('layouts.app')

@section('title', 'Quotations')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1>Quotations</h1>
    <a href="{{ route('seller.quotations.create') }}" class="btn btn-success">Create Quotation</a>
</div>

<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>Quotation #</th>
                <th>Customer</th>
                <th>Total</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($quotations as $quotation)
            <tr>
                <td>{{ $quotation->quotation_number }}</td>
                <td>{{ $quotation->customer->name }}</td>
                <td>${{ number_format($quotation->total, 2) }}</td>
                <td>
                    <span style="padding: 0.25rem 0.75rem; border-radius: 4px; font-size: 0.875rem; 
                        @if($quotation->status == 'pending') background-color: #e67e22; 
                        @elseif($quotation->status == 'accepted') background-color: #2ecc71; 
                        @else background-color: #e74c3c; @endif 
                        color: white;">
                        {{ ucfirst($quotation->status) }}
                    </span>
                </td>
                <td>{{ $quotation->created_at->format('Y-m-d') }}</td>
                <td>
                    <a href="{{ route('seller.quotations.show', $quotation) }}" class="btn btn-primary" style="padding: 0.5rem 1rem; margin-right: 0.5rem;">View</a>
                    @if($quotation->status === 'pending')
                    <a href="{{ route('seller.quotations.edit', $quotation) }}" class="btn btn-success" style="padding: 0.5rem 1rem; margin-right: 0.5rem;">Edit</a>
                    @endif
                    <form action="{{ route('seller.quotations.destroy', $quotation) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" style="padding: 0.5rem 1rem;" onclick="return confirm('Delete this quotation?')">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 2rem;">No quotations found. <a href="{{ route('seller.quotations.create') }}">Create your first quotation</a></td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 1rem;">
        {{ $quotations->links() }}
    </div>
</div>
@endsection
