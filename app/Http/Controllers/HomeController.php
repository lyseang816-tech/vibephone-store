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
            $search = $request->string('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->float('max_price'));
        }

        if ($request->filled('filter')) {
            match ($request->string('filter')->toString()) {
                'price_asc'  => $query->orderBy('price', 'asc'),
                'price_desc' => $query->orderBy('price', 'desc'),
                'in_stock'   => $query->where('stock', '>', 0),
                default      => $query->latest(),
            };
        } else {
            $query->latest();
        }

        $products = $query->get();
        $categories = Category::orderBy('name')->get();

        return view('shop.products', compact('products', 'categories'));
    }

    public function detail(Product $product)
    {
        $product->load('category');
        return view('shop.product_detail', compact('product'));
    }
}