@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Product</h2>

    @include('partials.flash')

    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('products.form', ['product' => $product])
        <button type="submit" class="btn btn-primary">Update Product</button>
    </form>
</div>
@endsection
