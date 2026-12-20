<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('name')->get();
        $featuredProducts = Product::with('category')
            ->where('status', 'active')
            ->latest()
            ->take(6)
            ->get();

        return view('shop.index', compact('categories', 'featuredProducts'));
    }

    public function products(Request $request)
{
    $query = Product::with('category')->where('status', 'active');

    if ($request->filled('search')) {
        $search = trim($request->string('search')->toString());
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%");
        });
    }

    if ($request->filled('category_id')) {
        $query->where('category_id', $request->integer('category_id'));
    }

    $filter = $request->string('filter')->toString();

    match ($filter) {
        'price_desc' => $query->orderBy('price', 'desc'),
        'in_stock'   => $query->where('stock', '>', 0)->orderBy('price', 'asc'),
        'latest'     => $query->latest(),
        default      => $query->orderBy('price', 'asc'),
    };

    $products = $query->get();
    $categories = Category::orderBy('name')->get();

    return view('shop.products', compact('products', 'categories'));
}
public function detail(Product $product) // ឬ ($id) បើ route ប្រើ {id}
{
    $product->load('category');

    return view('shop.product_detail', compact('product'));
}
}