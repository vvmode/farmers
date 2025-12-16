<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Item;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = auth()->user()->cart;
        if (!$cart) {
            $cart = Cart::create(['customer_id' => auth()->id()]);
        }
        $cart->load('items.item');
        return view('customer.cart', compact('cart'));
    }

    public function add(Request $request, Item $item)
    {
        $cart = auth()->user()->cart;
        if (!$cart) {
            $cart = Cart::create(['customer_id' => auth()->id()]);
        }

        $cartItem = $cart->items()->where('item_id', $item->id)->first();
        
        if ($cartItem) {
            $cartItem->quantity += $request->input('quantity', 1);
            $cartItem->save();
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'item_id' => $item->id,
                'quantity' => $request->input('quantity', 1),
                'price' => $item->price,
            ]);
        }

        return redirect()->back()->with('success', 'Item added to cart');
    }

    public function update(Request $request, CartItem $cartItem)
    {
        if ($cartItem->cart->customer_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cartItem->update($validated);

        return redirect()->route('customer.cart')->with('success', 'Cart updated');
    }

    public function remove(CartItem $cartItem)
    {
        if ($cartItem->cart->customer_id !== auth()->id()) {
            abort(403);
        }

        $cartItem->delete();

        return redirect()->route('customer.cart')->with('success', 'Item removed from cart');
    }

    public function clear()
    {
        $cart = auth()->user()->cart;
        if ($cart) {
            $cart->items()->delete();
        }

        return redirect()->route('customer.cart')->with('success', 'Cart cleared');
    }
}
