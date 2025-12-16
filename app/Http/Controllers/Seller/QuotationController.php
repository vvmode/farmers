<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Quotation;
use App\Models\QuotationItem;
use App\Models\User;
use App\Models\Item;
use Illuminate\Http\Request;

class QuotationController extends Controller
{
    public function index()
    {
        $quotations = auth()->user()->sellerQuotations()->with('customer')->latest()->paginate(15);
        return view('seller.quotations.index', compact('quotations'));
    }

    public function create()
    {
        $customers = User::where('role', 'customer')->get();
        $items = auth()->user()->items()->where('is_active', true)->get();
        return view('seller.quotations.create', compact('customers', 'items'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:users,id',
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

        $quotation = Quotation::create([
            'seller_id' => auth()->id(),
            'customer_id' => $validated['customer_id'],
            'quotation_number' => 'QUO-' . time(),
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $total,
            'notes' => $validated['notes'] ?? null,
        ]);

        foreach ($validated['items'] as $item) {
            $itemModel = Item::find($item['item_id']);
            QuotationItem::create([
                'quotation_id' => $quotation->id,
                'item_id' => $item['item_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $itemModel->price,
                'total_price' => $itemModel->price * $item['quantity'],
            ]);
        }

        return redirect()->route('seller.quotations.index')->with('success', 'Quotation created successfully');
    }

    public function show(Quotation $quotation)
    {
        if ($quotation->seller_id !== auth()->id()) {
            abort(403);
        }
        $quotation->load('items.item', 'customer');
        return view('seller.quotations.show', compact('quotation'));
    }

    public function edit(Quotation $quotation)
    {
        if ($quotation->seller_id !== auth()->id() || $quotation->status !== 'pending') {
            abort(403);
        }
        $customers = User::where('role', 'customer')->get();
        $items = auth()->user()->items()->where('is_active', true)->get();
        $quotation->load('items.item');
        return view('seller.quotations.edit', compact('quotation', 'customers', 'items'));
    }

    public function update(Request $request, Quotation $quotation)
    {
        if ($quotation->seller_id !== auth()->id() || $quotation->status !== 'pending') {
            abort(403);
        }

        $validated = $request->validate([
            'customer_id' => 'required|exists:users,id',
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

        $quotation->update([
            'customer_id' => $validated['customer_id'],
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $total,
            'notes' => $validated['notes'] ?? null,
        ]);

        $quotation->items()->delete();

        foreach ($validated['items'] as $item) {
            $itemModel = Item::find($item['item_id']);
            QuotationItem::create([
                'quotation_id' => $quotation->id,
                'item_id' => $item['item_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $itemModel->price,
                'total_price' => $itemModel->price * $item['quantity'],
            ]);
        }

        return redirect()->route('seller.quotations.index')->with('success', 'Quotation updated successfully');
    }

    public function destroy(Quotation $quotation)
    {
        if ($quotation->seller_id !== auth()->id()) {
            abort(403);
        }
        $quotation->delete();
        return redirect()->route('seller.quotations.index')->with('success', 'Quotation deleted successfully');
    }
}
