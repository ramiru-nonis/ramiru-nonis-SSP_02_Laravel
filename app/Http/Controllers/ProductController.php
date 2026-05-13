<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('mainImage');

        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('brand', 'LIKE', "%{$search}%")
                  ->orWhere('model_name', 'LIKE', "%{$search}%");
            });
        }

        $products = $query->where('status', 'active')->get();

        return view('customer.products', [
            'products' => $products,
            'category' => $request->category,
            'search' => $request->search,
        ]);
    }

    public function show(int $id)
    {
        $product = Product::with('images')->findOrFail($id);
        $related = Product::where('category', $product->category)
            ->where('id', '!=', $product->id)
            ->where('status', 'active')
            ->with('mainImage')
            ->limit(4)
            ->get();

        return view('customer.product-detail', compact('product', 'related'));
    }
}
