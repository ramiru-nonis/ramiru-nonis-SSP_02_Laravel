<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class ApiController extends Controller
{
    /**
     * Public endpoint to list all products.
     */
    public function products()
    {
        return response()->json(Product::with('mainImage')->get());
    }

    /**
     * Authenticate a user and return a Sanctum token.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token
        ]);
    }

    /**
     * Protected endpoint to view current user's orders.
     */
    public function orders(Request $request)
    {
        return response()->json($request->user()->orders()->with('product')->get());
    }

    /**
     * Admin only endpoint to see all system statistics via API.
     */
    public function stats(Request $request)
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json([
            'total_products' => Product::count(),
            'total_orders' => Order::count(),
            'total_users' => User::count(),
            'revenue' => Order::selectRaw('SUM(price * quantity) as total')->value('total') ?? 0,
        ]);
    }
}
