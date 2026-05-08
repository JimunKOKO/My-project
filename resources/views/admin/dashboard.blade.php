<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
        }

        .navbar {
            background: #111827;
        }

        .navbar-brand {
            font-weight: bold;
        }

        .stat-card {
            border-radius: 15px;
            padding: 20px;
            color: white;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .card1 { background: linear-gradient(135deg, #667eea, #764ba2); }
        .card2 { background: linear-gradient(135deg, #f093fb, #f5576c); }
        .card3 { background: linear-gradient(135deg, #4facfe, #00f2fe); }
        .card4 { background: linear-gradient(135deg, #43e97b, #38f9d7); }

        .stat-number {
            font-size: 35px;
            font-weight: bold;
        }

        .sidebar {
            width: 220px;
            background: white;
            min-height: 100vh;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }

        .sidebar a {
            display: block;
            padding: 12px;
            color: #333;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: #f0f0f0;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark px-4">
    <span class="navbar-brand text-white">Inventory System</span>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-danger btn-sm">Logout</button>
    </form>
</nav>

<div class="d-flex">

    <!-- Sidebar -->
    <div class="sidebar">
        <a href="/admin/dashboard">Dashboard</a>
        <a href="{{ route('categories.index') }}">Categories</a>
        <a href="{{ route('products.index') }}">Products</a>
        <a href="{{ route('suppliers.index') }}">Suppliers</a>
        <a href="{{ route('customers.index') }}">Customers</a>
        <a href="{{ route('stockin.index') }}">Stock In</a>
        <a href="{{ route('stockout.index') }}">Stock Out</a>
    </div>

    <!-- Content -->
    <div class="p-4 w-100">

        <h2 class="mb-4">Dashboard</h2>

        <div class="row g-4">
            <div class="col-md-3">
                <div class="stat-card card1">
                    <p>Products</p>
                    <div class="stat-number">{{ $products }}</div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-card card2">
                    <p>Categories</p>
                    <div class="stat-number">{{ $categories }}</div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-card card3">
                    <p>Suppliers</p>
                    <div class="stat-number">{{ $suppliers }}</div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-card card4">
                    <p>Customers</p>
                    <div class="stat-number">{{ $customers }}</div>
                </div>
            </div>
        </div>

        <div class="mt-5">
            <h5>Quick Actions</h5>

            <a href="{{ route('products.create') }}" class="btn btn-primary">+ Add Product</a>
            <a href="{{ route('categories.create') }}" class="btn btn-dark">+ Add Category</a>
            <a href="{{ route('stockin.create') }}" class="btn btn-success">+ Stock In</a>
            <a href="{{ route('stockout.create') }}" class="btn btn-warning">- Stock Out</a>
        </div>

    </div>

</div>

</body>
</html>
