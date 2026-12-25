<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
            E-Commerce Admin
        </a>

        <div class="d-flex align-items-center gap-3">
            <span class="text-white">
                {{ auth()->user()->name }}
            </span>

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm">
                    Logout
                </button>
            </form>
        </div>
    </div>
</nav>

<div class="container py-5">

    <h2 class="fw-bold">Admin Dashboard</h2>
    <p class="text-muted mb-4">
        Welcome, {{ auth()->user()->name }}!
        Manage your e-commerce system here.
    </p>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5>Categories</h5>
                    <p class="text-muted">Manage product categories.</p>
                    <a href="{{ route('admin.categories.index') }}"
                       class="btn btn-primary">
                        Manage Categories
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5>Products</h5>
                    <p class="text-muted">Manage products and variants.</p>
                    <a href="{{ route('admin.products.index') }}"
                       class="btn btn-primary">
                        Manage Products
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5>Inventory</h5>
                    <p class="text-muted">Update stock and view movements.</p>
                    <a href="{{ route('admin.inventory.index') }}"
                       class="btn btn-primary">
                        Manage Inventory
                    </a>
                </div>
            </div>
        </div>
<div class="col-md-4">
    <div class="card shadow-sm border-0 h-100">
        <div class="card-body">
            <h5>Product Variants</h5>
            <p class="text-muted">
                Manage product sizes, colors and stock.
            </p>

            <a href="{{ route('admin.variants.index') }}"
               class="btn btn-primary">
                Manage Variants
            </a>
        </div>
    </div>
</div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5>Orders</h5>
                    <p class="text-muted">View orders and update order status.</p>
                    <a href="{{ route('admin.orders.index') }}"
                       class="btn btn-primary">
                        Manage Orders
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>