<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = collect($cart)->sum(fn ($item) => $item['price'] * $item['quantity']);

        return view('shop.cart', compact('cart', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'nullable|integer|min:1',
        ]);

        if ($product->status !== 'active' || $product->stock < 1) {
            return back()->with('error', 'ផលិតផលនេះអស់ពីស្តុកហើយ។');
        }

        $qty = (int) $request->input('quantity', 1);
        $cart = session()->get('cart', []);

        $currentQty = $cart[$product->id]['quantity'] ?? 0;
        $newQty = min($product->stock, $currentQty + $qty);

        $cart[$product->id] = [
            'id'       => $product->id,
            'name'     => $product->name,
            'price'    => (float) $product->price,
            'image'    => $product->image,
            'quantity' => $newQty,
        ];

        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', "បានបន្ថែម {$product->name} ចូលកន្ត្រក។");
    }

    public function update(Request $request, int $productId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = session()->get('cart', []);
        if (! isset($cart[$productId])) {
            return back();
        }

        $product = Product::find($productId);
        $maxStock = $product ? max(1, $product->stock) : 99;
        $cart[$productId]['quantity'] = min($maxStock, (int) $request->quantity);

        session()->put('cart', $cart);

        return back()->with('success', 'បានកែប្រែចំនួនទំនិញ។');
    }

    public function remove(int $productId)
    {
        $cart = session()->get('cart', []);
        unset($cart[$productId]);
        session()->put('cart', $cart);

        return back()->with('success', 'បានដកទំនិញចេញពីកន្ត្រក។');
    }
}