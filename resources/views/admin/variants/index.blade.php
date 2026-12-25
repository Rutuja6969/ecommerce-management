<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">
    <div class="d-flex justify-content-between mb-3">
        <h2>Product Variants</h2>
        <a href="{{ route('admin.variants.create') }}" class="btn btn-primary">Add Variant</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @foreach($errors->all() as $error)
        <div class="alert alert-danger">{{ $error }}</div>
    @endforeach

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Product</th>
                <th>SKU</th>
                <th>Size</th>
                <th>Color</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($variants as $variant)
                <tr>
                    <td>{{ $variant->product->name }}</td>
                    <td>{{ $variant->sku }}</td>
                    <td>{{ $variant->size }}</td>
                    <td>{{ $variant->color }}</td>
                    <td>{{ $variant->price }}</td>
                    <td>{{ $variant->stock }}</td>
                    <td>{{ $variant->status ? 'Active' : 'Inactive' }}</td>
                    <td>
                        <a class="btn btn-warning btn-sm" href="{{ route('admin.variants.edit', $variant) }}">Edit</a>

                        <form class="d-inline" method="POST"
                              action="{{ route('admin.variants.destroy', $variant) }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('Delete variant?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8">No variants found.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $variants->links() }}
</div>