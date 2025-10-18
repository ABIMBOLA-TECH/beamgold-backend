<div class="mb-3">
    <label>Name</label>
    <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" class="form-control" required>
</div>

<div class="mb-3">
    <label>Category</label>
    <input type="text" name="category" value="{{ old('category', $product->category ?? '') }}" class="form-control" required>
</div>

<div class="mb-3">
    <label>Main</label>
    <select name="main" class="form-control" required>
        <option value="retail" {{ (old('main', $product->main ?? '') == 'retail') ? 'selected' : '' }}>Retail</option>
        <option value="wholesale" {{ (old('main', $product->main ?? '') == 'wholesale') ? 'selected' : '' }}>Wholesale</option>
    </select>
</div>

<div class="mb-3">
    <label>Price</label>
    <input type="number" name="price" value="{{ old('price', $product->price ?? '') }}" class="form-control" required>
</div>

<div class="mb-3">
    <label>Stock</label>
    <input type="number" name="stock" value="{{ old('stock', $product->stock ?? '') }}" class="form-control" required>
</div>

<div class="mb-3">
    <label>Image</label>
    <input type="file" name="image" class="form-control">
    @if (!empty($product->image))
        <img src="{{ asset('storage/' . $product->image) }}" width="100" class="mt-2">
    @endif
</div>

<div class="mb-3">
    <label>Description</label>
    <textarea name="description" class="form-control">{{ old('description', $product->description ?? '') }}</textarea>
</div>
