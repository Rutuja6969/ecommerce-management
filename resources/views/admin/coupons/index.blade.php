<!DOCTYPE html>
<html>
<head>
    <title>Coupons</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

    <h2>Coupon Management</h2>

    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Dashboard</a>
    <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary">Add Coupon</a>

    @if(session('success'))
        <div class="alert alert-success mt-3">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered mt-4">
        <thead>
            <tr>
                <th>Code</th><th>Type</th><th>Value</th>
                <th>Status</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($coupons as $coupon)
                <tr>
                    <td>{{ $coupon->code }}</td>
                    <td>{{ $coupon->type }}</td>
                    <td>{{ $coupon->value }}</td>
                    <td>{{ $coupon->status ? 'Active' : 'Inactive' }}</td>
                    <td>
                        <a class="btn btn-sm btn-warning" href="{{ route('admin.coupons.edit', $coupon) }}">Edit</a>
                        @if($coupon->status)
                            <form action="{{ route('admin.coupons.destroy', $coupon) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Deactivate</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $coupons->links() }}
</body>
</html>