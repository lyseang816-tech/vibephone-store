<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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
        $categories = Category::orderBy('name')->get();

        return view('admin.stock', compact('products', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'stock' => 'required|integer|min:0',
        ]);

        $updatedProduct = DB::transaction(function () use ($product, $validated) {
            $lockedProduct = Product::lockForUpdate()->findOrFail($product->id);
            $oldStock = $lockedProduct->stock;
            $newStock = (int) $validated['stock'];

            $lockedProduct->update(['stock' => $newStock]);

            Log::info('admin.stock.updated', [
                'product_id'   => $lockedProduct->id,
                'product_name' => $lockedProduct->name,
                'admin_id'     => Auth::id(),
                'from'         => $oldStock,
                'to'           => $newStock,
            ]);

            return $lockedProduct;
        });

        return back()->with(
            'success',
            "បានធ្វើបច្ចុប្បន្នភាពស្តុកសម្រាប់ {$updatedProduct->name} ទៅជា {$updatedProduct->stock}!"
        );
    }
}