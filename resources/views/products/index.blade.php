@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Product List</h2>

    {{-- 🔍 Filter Form --}}
    <form method="GET" action="{{ route('products.index') }}" class="mb-4">
        <input type="text" name="search" placeholder="Search products..." value="{{ request('search') }}" class="form-control mb-2">
        <select name="category" class="form-control mb-2">
            <option value="">All Categories</option>
            <option value="Electronics" {{ request('category') == 'Electronics' ? 'selected' : '' }}>Electronics</option>
            <option value="Footwear" {{ request('category') == 'Footwear' ? 'selected' : '' }}>Footwear</option>
        </select>
        <button type="submit" class="btn btn-primary">Filter</button>
    </form>

    @include('partials.flash')

    <a href="{{ route('products.create') }}" class="btn btn-primary mb-3">Add Product</a>

    {{-- 🔢 Admin Table View --}}
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>Category</th>
                <th>Main</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
            <tr>
                <td>{{ $product->name }}</td>
                <td>{{ $product->category }}</td>
                <td>{{ ucfirst($product->main) }}</td>
                <td>₦{{ number_format($product->price, 2) }}</td>
                <td>{{ $product->stock }}</td>
                <td>
                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this product?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- 🖼️ Visual Card Layout --}}
    <h3 class="mt-5">Product Gallery</h3>
    <div class="row">
        @foreach($products as $product)
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <img src="{{ Storage::url($product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                <div class="card-body">
                    <h5 class="card-title">{{ $product->name }}</h5>
                    <p class="card-text">₦{{ number_format($product->price) }}</p>
                    <p class="card-text">{{ $product->description }}</p>
                    <p class="card-text"><strong>Stock:</strong> {{ $product->stock }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
