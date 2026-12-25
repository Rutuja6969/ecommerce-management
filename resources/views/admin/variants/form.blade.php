<select name="product_id" class="form-control mb-3" required>
    <option value="">Select Product</option>
    @foreach($products as $product)
        <option value="{{ $product->id }}"
            {{ old('product_id', $variant->product_id ?? '') == $product->id ? 'selected' : '' }}>
            {{ $product->name }}
        </option>
    @endforeach
</select>

<label>SKU</label>
<input name="sku" class="form-control mb-3"
       value="{{ old('sku', $variant->sku ?? '') }}" required>

<label>Size</label>
<input name="size" class="form-control mb-3"
       value="{{ old('size', $variant->size ?? '') }}">

<label>Color</label>
<input name="color" class="form-control mb-3"
       value="{{ old('color', $variant->color ?? '') }}">

<label>Price</label>
<input type="number" step="0.01" min="0" name="price" class="form-control mb-3"
       value="{{ old('price', $variant->price ?? '') }}">

<label>Stock</label>
<input type="number" min="0" name="stock" class="form-control mb-3"
       value="{{ old('stock', $variant->stock ?? 0) }}" required>

<label>Status</label>
<select name="status" class="form-control mb-3">
    <option value="1" {{ old('status', $variant->status ?? 1) == 1 ? 'selected' : '' }}>Active</option>
    <option value="0" {{ old('status', $variant->status ?? 1) == 0 ? 'selected' : '' }}>Inactive</option>
</select>

<button class="btn btn-success">Save</button>