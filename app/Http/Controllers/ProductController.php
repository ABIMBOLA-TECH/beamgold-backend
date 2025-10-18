<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of products for Blade view with filtering.
     */
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->get();

        return view('products.index', compact('products'));
    }

    /**
     * Display a listing of products as JSON for API.
     */
    public function apiIndex()
    {
        $products = Product::all()->map(function ($product) {
            $product->image = $product->image ? asset('storage/' . $product->image) : null;
            return $product;
        });

        return response()->json($products);
    }

    /**
     * Display the specified product as JSON.
     */
    public function show(Product $product)
    {
        $product->image = $product->image ? asset('storage/' . $product->image) : null;
        return response()->json($product);
    }

    /**
     * Filter products via query parameters (main, category, search).
     * Used by frontend JS to dynamically load products.
     */
    public function filter(Request $request)
    {
        $query = Product::query();

        if ($request->filled('main')) {
            $query->where('main', $request->main);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->get()->map(function ($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->image ? asset('storage/' . $product->image) : null,
                'stock' => $product->stock,
                'main' => $product->main,
                'category' => $product->category,
            ];
        });

        return response()->json($products);
    }

    /**
     * 🔍 Search products by keyword across name, category, and main.
     * Used by global search bar in frontend.
     */
public function search(Request $request)
{
    $rawQuery = strtolower($request->query('q'));
    $keywords = array_filter(explode(' ', $rawQuery));

    $products = Product::query();

    foreach ($keywords as $word) {
        $products->where(function ($q) use ($word) {
            $q->whereRaw('LOWER(name) LIKE ?', ["%{$word}%"])
              ->orWhereRaw('LOWER(category) LIKE ?', ["%{$word}%"])
              ->orWhereRaw('LOWER(main) LIKE ?', ["%{$word}%"]);
        });
    }

    $results = $products->get()->map(function ($product) {
        return [
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
            'image' => $product->image ? asset('storage/' . $product->image) : null,
            'stock' => $product->stock,
            'main' => $product->main,
            'category' => $product->category,
        ];
    });

    return response()->json($results);
}



    /**
     * Show the form for creating a new product.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Store a newly created product in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'main' => 'required|in:retail,wholesale',
            'price' => 'required|numeric',
            'image' => 'nullable|image',
            'description' => 'nullable|string',
            'stock' => 'required|integer',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($validated);

        return redirect()->route('products.index')->with('success', 'Product added successfully!');
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    /**
     * Update the specified product in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'main' => 'required|in:retail,wholesale',
            'price' => 'required|numeric',
            'image' => 'nullable|image',
            'description' => 'nullable|string',
            'stock' => 'required|integer',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($validated);

        return redirect()->route('products.index')->with('success', 'Product updated successfully!');
    }

    /**
     * Remove the specified product from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted successfully!');
    }
}
