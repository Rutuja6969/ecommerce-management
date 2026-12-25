<!DOCTYPE html>
<html>
<head>
    <title>Order Management</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>
<body class="bg-light">

<div class="container py-4">

    <h3 class="mb-4">Order Management</h3>

    <form method="GET" class="row g-2 mb-4">

        <div class="col-md-4">
            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Order number or customer"
                   value="{{ request('search') }}">
        </div>

        <div class="col-md-3">
            <select name="order_status" class="form-select">
                <option value="">All Order Statuses</option>

                @foreach(['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled', 'return_requested', 'returned'] as $status)
                    <option value="{{ $status }}"
                        @selected(request('order_status') === $status)>
                        {{ ucfirst(str_replace('_', ' ', $status)) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <select name="payment_status" class="form-select">
                <option value="">All Payment Statuses</option>

                @foreach(['pending', 'successful', 'failed', 'refunded'] as $status)
                    <option value="{{ $status }}"
                        @selected(request('payment_status') === $status)>
                        {{ ucfirst($status) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <button class="btn btn-primary w-100">Filter</button>
        </div>

    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">

                <thead class="table-dark">
                    <tr>
                        <th>Order Number</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Order Status</th>
                        <th>Payment</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>{{ $order->order_number }}</td>
                            <td>{{ $order->recipient_name }}</td>
                            <td>₹{{ $order->total_amount }}</td>
                            <td>{{ $order->order_status }}</td>
                            <td>{{ $order->payment_status }}</td>
                            <td>
                                <a href="{{ route('admin.orders.show', $order) }}"
                                   class="btn btn-sm btn-primary">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                No orders found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $orders->links() }}
    </div>

</div>

</body>
</html>