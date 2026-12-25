<!DOCTYPE html>
<html>
<head>
    <title>Order Details</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>
<body class="bg-light">

<div class="container py-4">

    <a href="{{ route('admin.orders.index') }}"
       class="btn btn-secondary mb-3">
        Back to Orders
    </a>

    <h3>Order: {{ $order->order_number }}</h3>

    <div class="card p-3 my-3">
        <h5>Customer Information</h5>

        <p>Name: {{ $order->recipient_name }}</p>
        <p>Email: {{ $order->user->email }}</p>
        <p>Phone: {{ $order->phone }}</p>

        <p>
            Address: {{ $order->address_line_1 }},
            {{ $order->city }},
            {{ $order->state }} - {{ $order->postal_code }}
        </p>
    </div>

    <div class="card p-3 mb-3">
        <h5>Order Information</h5>

        <p>Order Status: {{ $order->order_status }}</p>
        <p>Payment Method: {{ $order->payment_method }}</p>
        <p>Payment Status: {{ $order->payment_status }}</p>
        <p>Subtotal: ₹{{ $order->subtotal }}</p>
        <p>Discount: ₹{{ $order->discount_amount }}</p>
        <p>Delivery Charge: ₹{{ $order->delivery_charge }}</p>

        <h5>Total: ₹{{ $order->total_amount }}</h5>
    </div>
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        {{ $errors->first() }}
    </div>
@endif

@php
    $nextStatus = [
        'pending' => 'confirmed',
        'confirmed' => 'processing',
        'processing' => 'shipped',
        'shipped' => 'delivered',
    ][$order->order_status] ?? null;
@endphp

@if($nextStatus)
    <div class="card p-3 mb-3">
        <h5>Update Order Status</h5>

        <form method="POST"
              action="{{ route('admin.orders.status', $order) }}">
            @csrf
            @method('PATCH')
            <input type="hidden"
       name="order_status"
       value="{{ $nextStatus }}">

            <button type="submit" class="btn btn-success">
                Mark as {{ ucfirst($nextStatus) }}
            </button>
        </form>
    </div>
@endif
    <div class="card p-3 mb-3">
        <h5>Order Items</h5>

        <table class="table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Variant</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Total</th>
                </tr>
            </thead>

            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product_name }}</td>
                        <td>{{ $item->variant_details }}</td>
                        <td>₹{{ $item->unit_price }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>₹{{ $item->total_amount }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="card p-3">
        <h5>Payment History</h5>

        @forelse($order->payments as $payment)
            <p>Payment ID: {{ $payment->id }}</p>
        @empty
            <p>No payments found.</p>
        @endforelse
    </div>

</div>

</body>
</html>