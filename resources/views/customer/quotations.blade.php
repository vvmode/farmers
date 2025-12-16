@extends('layouts.app')

@section('title', 'My Quotations')

@section('content')
<h1 style="margin-bottom: 2rem;">My Quotations</h1>

<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>Quotation #</th>
                <th>Seller</th>
                <th>Total</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($quotations as $quotation)
            <tr>
                <td>{{ $quotation->quotation_number }}</td>
                <td>{{ $quotation->seller->name }}</td>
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
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; padding: 2rem;">No quotations found</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 1rem;">
        {{ $quotations->links() }}
    </div>
</div>
@endsection
