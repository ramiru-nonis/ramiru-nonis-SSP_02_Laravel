<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $items = Cart::where('customerID', $user->id)
            ->with(['product.mainImage'])
            ->get();

        $subtotal = $items->sum(function($item) {
            return $item->product->price * $item->quantity;
        });

        $tax = $subtotal * 0.08;
        $total = $subtotal + $tax;

        return view('customer.cart', [
            'items' => $items,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $total,
        ]);
    }

    public function add(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:products,id',
            'qty' => 'required|integer|min:1',
        ]);

        $user = Auth::user();
        $productId = $request->id;
        $quantity = $request->qty;

        $cartItem = Cart::where('customerID', $user->id)
            ->where('productID', $productId)
            ->first();

        if ($cartItem) {
            $cartItem->quantity += $quantity;
            $cartItem->save();
        } else {
            Cart::create([
                'customerID' => $user->id,
                'productID' => $productId,
                'quantity' => $quantity,
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Product added to cart.');
    }

    public function remove(int $id)
    {
        $user = Auth::user();
        Cart::where('customerID', $user->id)
            ->where('id', $id)
            ->delete();

        return redirect()->route('cart.index')->with('success', 'Product removed from cart.');
    }

    public function checkout()
    {
        $user = Auth::user();
        $items = Cart::where('customerID', $user->id)->with('product')->get();
        
        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $subtotal = $items->sum(function($item) {
            return $item->product->price * $item->quantity;
        });
        $tax = $subtotal * 0.08;
        $total = $subtotal + $tax;

        return view('customer.checkout', compact('items', 'subtotal', 'tax', 'total'));
    }

    public function processCheckout(Request $request)
    {
        $user = Auth::user();
        $items = Cart::where('customerID', $user->id)->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index');
        }

        foreach ($items as $item) {
            \App\Models\Order::create([
                'customerID' => $user->id,
                'productID' => $item->productID,
                'quantity' => $item->quantity,
                'price' => $item->product->price,
                'status' => 'pending',
            ]);

            // Reduce stock
            $product = $item->product;
            $product->stock -= $item->quantity;
            $product->save();
        }

        // Clear cart
        Cart::where('customerID', $user->id)->delete();

        return redirect()->route('orders.index')->with('success', 'Your order has been placed successfully!');
    }
}
