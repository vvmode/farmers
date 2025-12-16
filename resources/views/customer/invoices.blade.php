@extends('layouts.app')

@section('title', 'My Invoices')

@section('content')
<h1 style="margin-bottom: 2rem;">My Invoices</h1>

<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>Invoice #</th>
                <th>Seller</th>
                <th>Total</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($invoices as $invoice)
            <tr>
                <td>{{ $invoice->invoice_number }}</td>
                <td>{{ $invoice->seller->name }}</td>
                <td>${{ number_format($invoice->total, 2) }}</td>
                <td>
                    <span style="padding: 0.25rem 0.75rem; border-radius: 4px; font-size: 0.875rem; 
                        @if($invoice->status == 'pending') background-color: #e67e22; 
                        @elseif($invoice->status == 'paid') background-color: #2ecc71; 
                        @else background-color: #e74c3c; @endif 
                        color: white;">
                        {{ ucfirst($invoice->status) }}
                    </span>
                </td>
                <td>{{ $invoice->created_at->format('Y-m-d') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; padding: 2rem;">No invoices found</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 1rem;">
        {{ $invoices->links() }}
    </div>
</div>
@endsection
