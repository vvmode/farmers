<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Quotation;
use App\Models\User;
use App\Models\Item;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = auth()->user()->sellerInvoices()->with('customer')->latest()->paginate(15);
        return view('seller.invoices.index', compact('invoices'));
    }

    public function create()
    {
        $customers = User::where('role', 'customer')->get();
        $items = auth()->user()->items()->where('is_active', true)->get();
        $quotations = auth()->user()->sellerQuotations()->where('status', 'accepted')->get();
        return view('seller.invoices.create', compact('customers', 'items', 'quotations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:users,id',
            'quotation_id' => 'nullable|exists:quotations,id',
            'items' => 'required|array',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.quantity' => 'required|integer|min:1',
            'tax' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $subtotal = 0;
        foreach ($validated['items'] as $item) {
            $itemModel = Item::find($item['item_id']);
            $subtotal += $itemModel->price * $item['quantity'];
        }

        $tax = $validated['tax'] ?? 0;
        $total = $subtotal + $tax;

        $invoice = Invoice::create([
            'seller_id' => auth()->id(),
            'customer_id' => $validated['customer_id'],
            'quotation_id' => $validated['quotation_id'] ?? null,
            'invoice_number' => 'INV-' . time(),
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $total,
            'notes' => $validated['notes'] ?? null,
        ]);

        foreach ($validated['items'] as $item) {
            $itemModel = Item::find($item['item_id']);
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'item_id' => $item['item_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $itemModel->price,
                'total_price' => $itemModel->price * $item['quantity'],
            ]);
        }

        return redirect()->route('seller.invoices.index')->with('success', 'Invoice created successfully');
    }

    public function show(Invoice $invoice)
    {
        if ($invoice->seller_id !== auth()->id()) {
            abort(403);
        }
        $invoice->load('items.item', 'customer');
        return view('seller.invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        if ($invoice->seller_id !== auth()->id() || $invoice->status === 'paid') {
            abort(403);
        }
        $customers = User::where('role', 'customer')->get();
        $items = auth()->user()->items()->where('is_active', true)->get();
        $invoice->load('items.item');
        return view('seller.invoices.edit', compact('invoice', 'customers', 'items'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        if ($invoice->seller_id !== auth()->id() || $invoice->status === 'paid') {
            abort(403);
        }

        $validated = $request->validate([
            'customer_id' => 'required|exists:users,id',
            'items' => 'required|array',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.quantity' => 'required|integer|min:1',
            'tax' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'status' => 'nullable|in:pending,paid,cancelled',
        ]);

        $subtotal = 0;
        foreach ($validated['items'] as $item) {
            $itemModel = Item::find($item['item_id']);
            $subtotal += $itemModel->price * $item['quantity'];
        }

        $tax = $validated['tax'] ?? 0;
        $total = $subtotal + $tax;

        $invoice->update([
            'customer_id' => $validated['customer_id'],
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $total,
            'notes' => $validated['notes'] ?? null,
            'status' => $validated['status'] ?? $invoice->status,
        ]);

        $invoice->items()->delete();

        foreach ($validated['items'] as $item) {
            $itemModel = Item::find($item['item_id']);
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'item_id' => $item['item_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $itemModel->price,
                'total_price' => $itemModel->price * $item['quantity'],
            ]);
        }

        return redirect()->route('seller.invoices.index')->with('success', 'Invoice updated successfully');
    }

    public function destroy(Invoice $invoice)
    {
        if ($invoice->seller_id !== auth()->id()) {
            abort(403);
        }
        $invoice->delete();
        return redirect()->route('seller.invoices.index')->with('success', 'Invoice deleted successfully');
    }
}
