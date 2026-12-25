<!DOCTYPE html>
<html>
<head>
    <title>Update Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

    <h2>Update Inventory</h2>

    <a href="{{ route('admin.inventory.index') }}" class="btn btn-secondary mb-3">
        Back
    </a>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.inventory.store') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Product Variant</label>
            <select name="product_variant_id" class="form-select" required>
                <option value="">Select Variant</option>

                @foreach($variants as $variant)
                    <option value="{{ $variant->id }}"
                        @selected(old('product_variant_id') == $variant->id)>
                        {{ $variant->product->name }} -
                        {{ $variant->sku }} |
                        Stock: {{ $variant->stock }}
                    </option>
                @endforeach

            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Movement Type</label>
            <select name="movement_type" class="form-select" required>
                <option value="stock_in" @selected(old('movement_type') === 'stock_in')>
                    Stock In
                </option>
                <option value="stock_out" @selected(old('movement_type') === 'stock_out')>
                    Stock Out
                </option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Quantity</label>
            <input type="number" name="quantity"
                   class="form-control"
                   value="{{ old('quantity') }}" min="1" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Remarks</label>
            <textarea name="remarks" class="form-control">{{ old('remarks') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            Update Stock
        </button>
    </form>

</body>
</html>