<!DOCTYPE html>
<html>
<head>
    <title>Inventory History</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

    <div class="d-flex justify-content-between mb-3">
        <h2>Inventory History</h2>
        <a href="{{ route('admin.inventory.create') }}" class="btn btn-primary">
            Update Stock
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Variant</th>
                <th>Type</th>
                <th>Quantity</th>
                <th>Previous</th>
                <th>New</th>
                <th>Created By</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($movements as $movement)
                <tr>
                    <td>{{ $movement->productVariant->sku }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $movement->movement_type)) }}</td>
                    <td>{{ $movement->quantity }}</td>
                    <td>{{ $movement->previous_stock }}</td>
                    <td>{{ $movement->new_stock }}</td>
                    <td>{{ $movement->creator?->name ?? '-' }}</td>
                    <td>{{ $movement->created_at->format('d-m-Y H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No movements found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $movements->links() }}

</body>
</html>