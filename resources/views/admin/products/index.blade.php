@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Products</h3>
    <a href="{{ route('products.create') }}" class="btn btn-primary">Add Product</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <table class="table table-bordered align-middle">
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Category</th>
                <th>SKU</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Status</th>
                <th width="180">Action</th>
            </tr>

            @foreach($products as $product)
            <tr>
                <td>
                    @if($product->image)
                        <img src="{{ asset($product->image) }}" width="60" height="60" style="object-fit:cover;">
                    @else
                        No image
                    @endif
                </td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->category->name ?? 'No Category' }}</td>
                <td>{{ $product->sku }}</td>
                <td>${{ $product->price }}</td>
                <td>{{ $product->quantity }}</td>
                <td>{{ $product->status }}</td>
                <td>
                    @if (auth()->user()->role == 'admin')
                    <a href="{{ route('products.delete', $product->id) }}" class="btn btn-danger btn-sm"
                       onclick="return confirm('Delete?')">Delete</a>
                    @endif
                </td>
            </tr>
            @endforeach
        </table>
    </div>
</div>
@endsection
