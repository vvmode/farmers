<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Quotation;
use App\Models\Invoice;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function dashboard()
    {
        $customer = auth()->user();
        $quotations = $customer->customerQuotations()->count();
        $invoices = $customer->customerInvoices()->count();
        $cartItems = $customer->cart ? $customer->cart->items()->count() : 0;

        return view('customer.dashboard', compact('quotations', 'invoices', 'cartItems'));
    }

    public function browse()
    {
        $items = Item::where('is_active', true)->with('seller')->paginate(12);
        return view('customer.browse', compact('items'));
    }

    public function quotations()
    {
        $quotations = auth()->user()->customerQuotations()->with('seller')->latest()->paginate(15);
        return view('customer.quotations', compact('quotations'));
    }

    public function invoices()
    {
        $invoices = auth()->user()->customerInvoices()->with('seller')->latest()->paginate(15);
        return view('customer.invoices', compact('invoices'));
    }
}
