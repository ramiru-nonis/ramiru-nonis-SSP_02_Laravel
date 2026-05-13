<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_products' => Product::count(),
            'total_users' => User::where('role', 'customer')->count(),
            'total_orders' => Order::count(),
            'total_revenue' => Order::selectRaw('SUM(price * quantity) as total')->value('total') ?? 0,
        ];

        $recent_orders = Order::with('customer')->latest()->take(5)->get();
        $top_products = Product::orderBy('stock', 'asc')->take(5)->get(); // Show low stock products
        return view('admin.dashboard', compact('stats', 'recent_orders', 'top_products'));
    }

    public function products()
    {
        $products = Product::with('mainImage')->latest()->get();
        return view('admin.products.index', compact('products'));
    }

    public function createProduct()
    {
        return view('admin.products.create');
    }

    public function storeProduct(Request $request)
    {
        $data = $request->validate([
            'brand' => 'required|string|max:255',
            'model_name' => 'required|string|max:255',
            'category' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'status' => 'required|in:active,inactive',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data['adminID'] = auth()->id();
        
        $image = $request->file('image');
        $imageName = time() . '.' . $image->extension();
        $image->move(public_path('uploads'), $imageName);
        $imagePath = '/uploads/' . $imageName;

        $product = Product::create($data);

        $product->images()->create([
            'image_path' => $imagePath,
            'is_main' => true,
        ]);

        return redirect()->route('admin.products')->with('success', 'Product created successfully.');
    }

    public function editProduct(int $id)
    {
        $product = Product::findOrFail($id);
        return view('admin.products.edit', compact('product'));
    }

    public function updateProduct(Request $request, int $id)
    {
        $product = Product::findOrFail($id);
        
        $data = $request->validate([
            'brand' => 'required|string|max:255',
            'model_name' => 'required|string|max:255',
            'category' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'status' => 'required|in:active,inactive',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->extension();
            $image->move(public_path('uploads'), $imageName);
            $imagePath = '/uploads/' . $imageName;

            $product->images()->where('is_main', true)->update(['is_main' => false]);
            $product->images()->create([
                'image_path' => $imagePath,
                'is_main' => true,
            ]);
        }

        $product->update($data);

        return redirect()->route('admin.products')->with('success', 'Product updated successfully.');
    }

    public function deleteProduct(int $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect()->route('admin.products')->with('success', 'Product deleted successfully.');
    }

    public function orders()
    {
        $orders = Order::with(['customer', 'product'])->latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function showOrder(int $id)
    {
        $order = Order::with(['customer', 'product'])->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    public function updateOrderStatus(Request $request, int $id)
    {
        $order = Order::findOrFail($id);
        $request->validate(['status' => 'required|in:pending,completed,cancelled']);
        
        $order->update(['status' => $request->status]);
        
        return back()->with('success', 'Order status updated successfully.');
    }

    public function users()
    {
        $users = User::where('role', 'customer')->latest()->get();
        return view('admin.users.index', compact('users'));
    }
}
