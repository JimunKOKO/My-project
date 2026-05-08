@extends('layouts.admin')

@section('content')
<h3>Remove Stock</h3>

<div class="card shadow-sm border-0 mt-3">
    <div class="card-body">
        <form action="{{ route('stockout.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Product</label>
                <select name="product_id" class="form-control" required>
                    <option value="">Select Product</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">
                            {{ $product->name }} | Current: {{ $product->quantity }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Customer</label>
                <select name="customer_id" class="form-control">
                    <option value="">No Customer</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Quantity</label>
                <input type="number" name="quantity" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Date</label>
                <input type="date" name="date" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Note</label>
                <textarea name="note" class="form-control"></textarea>
            </div>

            <button class="btn btn-primary">Save</button>
            <a href="{{ route('stockout.index') }}" class="btn btn-secondary">Back</a>
        </form>
    </div>
</div>
@endsection