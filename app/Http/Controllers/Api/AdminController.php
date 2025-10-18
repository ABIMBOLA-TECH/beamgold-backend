<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Order;
use App\Models\Product;

class AdminController extends Controller
{
    /**
     * Admin dashboard welcome message
     */
    public function index()
    {
        return response()->json(['message' => 'Welcome to the admin dashboard']);
    }

    /**
     * Fetch all registered users
     */
    public function users()
    {
        $users = User::select('id', 'name', 'email', 'created_at')->latest()->get();
        return response()->json($users);
    }

    /**
     * Fetch all orders, optionally filtered by status
     */
    public function orders(Request $request)
    {
        $query = Order::query();

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->select('id', 'status', 'total', 'created_at')->latest()->get();
        return response()->json($orders);
    }

    /**
     * Fetch all products, optionally filtered by name
     */
    public function products(Request $request)
    {
        $query = Product::query();

        if ($request->has('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        $products = $query->select('id', 'name', 'price', 'stock', 'main', 'category', 'image', 'created_at')->latest()->get();
        return response()->json($products);
    }

    /**
     * Create a new product
     */
    public function storeProduct(Request $request)
    {
        $product = new Product();
        // ✅ Validate incoming data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'main' => 'required|string',
            'category' => 'required|string',
            'image' => 'nullable|image|max:2048',
        ]);

        // ✅ Handle image upload
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $validated['image'] = $path;
        }

        // ✅ Save product to database
        $product = Product::create([
            'name' => $validated['name'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'main' => $validated['main'],
            'category' => $validated['category'],
            'image' => $validated['image'] ?? null,
        ]);

        // ✅ Return JSON response
        return response()->json(['message' => 'Product created successfully', 'product' => $product], 201);
    }

    /**
     * Update an existing product
     */
    public function updateProduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'price' => 'sometimes|numeric|min:0',
            'stock' => 'sometimes|integer|min:0',
            'main' => 'sometimes|string|max:255',
            'category' => 'sometimes|string|max:255',
            'image' => 'nullable|image|max:2048'
        ]);

        $product->fill($request->only(['name', 'price', 'stock', 'main', 'category']));

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $product->image = $path;
        }

        $product->save();

        return response()->json(['message' => 'Product updated successfully', 'product' => $product]);
    }

    /**
     * Delete a product
     */
    public function deleteProduct($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return response()->json(['message' => 'Product deleted successfully']);
    }

    /**
     * Show a single product
     */
    public function showProduct($id)
    {
        $product = Product::findOrFail($id);
        return response()->json($product);
    }
}
