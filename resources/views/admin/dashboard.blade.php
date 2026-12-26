<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body { background: #f4f6fa; }
        .stat-card {
            border: 0;
            border-radius: 15px;
            padding: 22px;
        }
        .stat-card h2 {
            font-weight: bold;
            margin-top: 12px;
        }
        .panel {
            background: white;
            padding: 22px;
            border-radius: 15px;
            height: 100%;
        }
        .panel h5 {
            font-weight: 600;
            margin-bottom: 20px;
        }
        .chart-box {
            height: 300px;
        }
        .nav-btn {
            text-decoration: none;
            color: #334155;
            background: white;
            padding: 12px 18px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
        }
        .nav-btn:hover {
            background: #0d6efd;
            color: white;
        }
    </style><style>
    body {
        background: #f4f6fb;
        color: #1e293b;
        font-family: 'Segoe UI', sans-serif;
    }

    .navbar {
        background: #111827 !important;
        padding: 14px 0;
    }

    .navbar-brand {
        font-weight: 700;
        font-size: 23px;
    }

    .stat-card {
        border: 1px solid #edf0f5;
        border-radius: 18px;
        padding: 22px;
        min-height: 145px;
        transition: 0.2s;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px #00000012 !important;
    }

    .stat-card span {
        font-size: 14px;
        font-weight: 500;
    }

    .stat-card h2 {
        font-size: 29px;
        font-weight: 700;
        margin-top: 14px;
    }

    .stat-card:nth-child(1) { border-top: 4px solid #6366f1; }

    .panel {
        background: white;
        padding: 24px;
        border-radius: 18px;
        border: 1px solid #edf0f5;
        height: 100%;
    }

    .panel h5 {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 24px;
    }

    .chart-box {
        height: 300px;
    }

    .nav-btn {
        text-decoration: none;
        color: #475569;
        background: white;
        padding: 12px 22px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        font-weight: 600;
        font-size: 14px;
        transition: 0.2s;
    }

    .nav-btn:hover {
        background: #4f46e5;
        color: white;
        border-color: #4f46e5;
    }

    .table {
        font-size: 14px;
    }

    .table thead th {
        background: #f8fafc;
        color: #64748b;
        font-weight: 600;
        border: 0;
        padding: 14px;
    }

    .table tbody td {
        padding: 15px 14px;
        border-color: #f1f5f9;
    }

    .badge {
        padding: 7px 12px;
        border-radius: 20px;
    }
</style>
</head>

<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid px-4">
        <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
            E-Commerce Admin
        </a>

        <div class="d-flex align-items-center gap-3">
            <span class="text-white">{{ auth()->user()->name }}</span>

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button class="btn btn-outline-light btn-sm">
                    Logout
                </button>
            </form>
        </div>
    </div>
</nav>

<div class="container-fluid px-4 py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold mb-1">Dashboard Overview</h2>

        <p class="text-muted mb-0">
            Welcome back, {{ auth()->user()->name }} 👋
            Here's what's happening with your store.
        </p>
    </div>

    <div class="text-end d-none d-md-block">
        <small class="text-muted">Today's Date</small>

        <div class="fw-semibold">
            {{ now()->format('d F Y') }}
        </div>
    </div>

</div>

    <!-- Statistics -->

    <div class="row g-3 mb-4">

        <div class="col-md">
            <div class="card stat-card shadow-sm">
                <span class="text-muted">Total Revenue</span>
                <h2>₹{{ number_format($totalRevenue, 2) }}</h2>
            </div>
        </div>

        <div class="col-md">
            <div class="card stat-card shadow-sm">
                <span class="text-muted">Total Orders</span>
                <h2>{{ $totalOrders }}</h2>
            </div>
        </div>

        <div class="col-md">
            <div class="card stat-card shadow-sm">
                <span class="text-muted">Products</span>
                <h2>{{ $totalProducts }}</h2>
            </div>
        </div>

        <div class="col-md">
            <div class="card stat-card shadow-sm">
                <span class="text-muted">Customers</span>
                <h2>{{ $totalCustomers }}</h2>
            </div>
        </div>

        <div class="col-md">
            <div class="card stat-card shadow-sm">
                <span class="text-danger">Low Stock</span>
                <h2 class="text-danger">{{ $lowStockCount }}</h2>
            </div>
        </div>

    </div>

    <!-- Management Navigation -->

    <div class="d-flex flex-wrap gap-2 mb-4">

        <a class="nav-btn" href="{{ route('admin.categories.index') }}">
            Categories
        </a>

        <a class="nav-btn" href="{{ route('admin.products.index') }}">
            Products
        </a>

        <a class="nav-btn" href="{{ route('admin.variants.index') }}">
            Variants
        </a>

        <a class="nav-btn" href="{{ route('admin.inventory.index') }}">
            Inventory
        </a>

        <a class="nav-btn" href="{{ route('admin.orders.index') }}">
            Orders
        </a>

    </div>

    <!-- Charts -->

    <div class="row g-3 mb-4">

        <div class="col-lg-8">
            <div class="panel shadow-sm">
                <h5>Monthly Sales</h5>

                <div class="chart-box">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="panel shadow-sm">
                <h5>Order Status</h5>

                <div class="chart-box">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>

    </div>

    <!-- Top Products and Low Stock -->

    <div class="row g-3 mb-4">

        <div class="col-lg-6">
            <div class="panel shadow-sm">

                <h5>Top Selling Products</h5>

                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Sold Quantity</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($topProducts as $product)
                            <tr>
                                <td>{{ $product->product_name }}</td>
                                <td>{{ $product->total_quantity }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center">
                                    No sales data available.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>

        <div class="col-lg-6">
            <div class="panel shadow-sm">

                <h5>Low Stock Alerts</h5>

                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>SKU</th>
                            <th>Size</th>
                            <th>Color</th>
                            <th>Stock</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($lowStock as $variant)
                            <tr>
                                <td>{{ $variant->sku }}</td>
                                <td>{{ $variant->size }}</td>
                                <td>{{ $variant->color }}</td>
                                <td class="text-danger">
                                    {{ $variant->stock }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">
                                    No low stock alerts.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>

    </div>

    <!-- Recent Orders -->

    <div class="panel shadow-sm">

        <h5>Recent Orders</h5>

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>Order Number</th>
                        <th>Amount</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($recentOrders as $order)
                        <tr>
                            <td>{{ $order->order_number }}</td>

                            <td>
                                ₹{{ number_format($order->total_amount, 2) }}
                            </td>

                            <td>
                                {{ ucfirst($order->payment_status) }}
                            </td>

                            <td>
                                <span class="badge bg-primary">
                                    {{ ucfirst($order->order_status) }}
                                </span>
                            </td>

                            <td>
                                {{ $order->created_at->format('d M Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                No orders available.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const salesData = @json($sales);
    const statusData = @json($orderStatuses);

    new Chart(document.getElementById('salesChart'), {
        type: 'bar',
        data: {
            labels: salesData.map(item => item.month),
            datasets: [{
                label: 'Revenue',
                data: salesData.map(item => item.total),
              backgroundColor: '#6366f1',
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: statusData.map(item => item.order_status),
            datasets: [{
                data: statusData.map(item => item.total),
                backgroundColor: [
                    '#0d6efd',
                    '#198754',
                    '#ffc107',
                    '#dc3545',
                    '#6f42c1',
                    '#20c997',
                    '#fd7e14',
                    '#6c757d'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
</script>

</body>
</html>