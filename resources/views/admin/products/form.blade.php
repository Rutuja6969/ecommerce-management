<div class="mb-3">
    <label>Category</label>
    <select name="category_id" class="form-control" required>
        <option value="">Select Category</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}"
                {{ old('category_id', $product->category_id ?? '') == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>Product Name</label>
    <input type="text" name="name" class="form-control"
           value="{{ old('name', $product->name ?? '') }}" required>
</div>

<div class="mb-3">
    <label>SKU</label>
    <input type="text" name="sku" class="form-control"
           value="{{ old('sku', $product->sku ?? '') }}" required>
</div>

<div class="mb-3">
    <label>Description</label>
    <textarea name="description" class="form-control">{{ old('description', $product->description ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label>Price</label>
    <input type="number" step="0.01" min="0" name="price"
           class="form-control" value="{{ old('price', $product->price ?? '') }}" required>
</div>

<div class="mb-3">
    <label>Discount Price</label>
    <input type="number" step="0.01" min="0" name="discount_price"
           class="form-control" value="{{ old('discount_price', $product->discount_price ?? '') }}">
</div>

<div class="mb-3">
    <label>Stock</label>
    <input type="number" min="0" name="stock" class="form-control"
           value="{{ old('stock', $product->stock ?? 0) }}" required>
</div>

<div class="mb-3">
    <label>Minimum Stock Alert</label>
    <input type="number" min="0" name="min_stock_alert" class="form-control"
           value="{{ old('min_stock_alert', $product->min_stock_alert ?? 5) }}" required>
</div>

<div class="mb-3">
    <label>Product Image</label>
    <input type="file" name="image" class="form-control"
           accept=".jpg,.jpeg,.png,.webp">

    @if(!empty($product->image))
        <img src="{{ asset('storage/'.$product->image) }}" width="100" class="mt-2">
    @endif
</div>

<div class="mb-3">
    <label>Status</label>
    <select name="status" class="form-control">
        <option value="1" {{ old('status', $product->status ?? 1) == 1 ? 'selected' : '' }}>Active</option>
        <option value="0" {{ old('status', $product->status ?? 1) == 0 ? 'selected' : '' }}>Inactive</option>
    </select>
</div>

<button type="submit" class="btn btn-success">Save Product</button>