@extends('layouts.app')

@section('title', 'Invoices')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1>Invoices</h1>
    <a href="{{ route('seller.invoices.create') }}" class="btn btn-success">Create Invoice</a>
</div>

<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>Invoice #</th>
                <th>Customer</th>
                <th>Total</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($invoices as $invoice)
            <tr>
                <td>{{ $invoice->invoice_number }}</td>
                <td>{{ $invoice->customer->name }}</td>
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
                <td>
                    <a href="{{ route('seller.invoices.show', $invoice) }}" class="btn btn-primary" style="padding: 0.5rem 1rem; margin-right: 0.5rem;">View</a>
                    @if($invoice->status !== 'paid')
                    <a href="{{ route('seller.invoices.edit', $invoice) }}" class="btn btn-success" style="padding: 0.5rem 1rem; margin-right: 0.5rem;">Edit</a>
                    @endif
                    <form action="{{ route('seller.invoices.destroy', $invoice) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" style="padding: 0.5rem 1rem;" onclick="return confirm('Delete this invoice?')">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 2rem;">No invoices found. <a href="{{ route('seller.invoices.create') }}">Create your first invoice</a></td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 1rem;">
        {{ $invoices->links() }}
    </div>
</div>
@endsection
