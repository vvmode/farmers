<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
    {
        $items = auth()->user()->items()->paginate(15);
        return view('seller.items.index', compact('items'));
    }

    public function create()
    {
        return view('seller.items.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        $validated['seller_id'] = auth()->id();

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('items', 'public');
        }

        Item::create($validated);

        return redirect()->route('seller.items.index')->with('success', 'Item created successfully');
    }

    public function show(Item $item)
    {
        if ($item->seller_id !== auth()->id()) {
            abort(403);
        }
        return view('seller.items.show', compact('item'));
    }

    public function edit(Item $item)
    {
        if ($item->seller_id !== auth()->id()) {
            abort(403);
        }
        return view('seller.items.edit', compact('item'));
    }

    public function update(Request $request, Item $item)
    {
        if ($item->seller_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|max:2048',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('items', 'public');
        }

        $item->update($validated);

        return redirect()->route('seller.items.index')->with('success', 'Item updated successfully');
    }

    public function destroy(Item $item)
    {
        if ($item->seller_id !== auth()->id()) {
            abort(403);
        }

        $item->delete();
        return redirect()->route('seller.items.index')->with('success', 'Item deleted successfully');
    }
}
