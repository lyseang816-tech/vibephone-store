<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->q . '%');
        }

        if ($request->filter === 'low') {
            $query->where('stock', '<=', 5);
        }

        $products = $query->orderBy('stock')->get();

        return view('admin.stock', compact('products'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'stock' => 'required|integer|min:0',
        ]);

        $product->update(['stock' => $validated['stock']]);

        return back()->with('success', "បានធ្វើបច្ចុប្បន្នភាពស្តុកសម្រាប់ {$product->name} ទៅជា {$validated['stock']}!");
    }
}