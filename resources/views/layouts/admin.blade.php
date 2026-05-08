<!DOCTYPE html>
<html>
<head>
    <title>Inventory System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark px-4">
    <a href="{{ route('admin.dashboard') }}" class="navbar-brand fw-bold">
        Inventory System
    </a>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-danger btn-sm">Logout</button>
    </form>
</nav>

<div class="d-flex">

    <div class="bg-white shadow-sm p-3" style="width:230px; min-height:100vh;">
        <a href="{{ route('admin.dashboard') }}" class="d-block mb-3 text-decoration-none">Dashboard</a>
        <a href="{{ route('categories.index') }}" class="d-block mb-3 text-decoration-none">Categories</a>
        <a href="{{ route('products.index') }}" class="d-block mb-3 text-decoration-none">Products</a>
        <a href="{{ route('suppliers.index') }}" class="d-block mb-3 text-decoration-none">Suppliers</a>
        <a href="{{ route('customers.index') }}" class="d-block mb-3 text-decoration-none">Customers</a>
        <a href="{{ route('stockin.index') }}" class="d-block mb-3 text-decoration-none">Stock In</a>
        <a href="{{ route('stockout.index') }}" class="d-block mb-3 text-decoration-none">Stock Out</a>
    </div>

    <div class="p-4 w-100">

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @yield('content')

    </div>

</div>

</body>
</html>
