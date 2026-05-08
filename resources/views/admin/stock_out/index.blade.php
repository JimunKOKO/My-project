@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Stock Out</h3>
    <a href="{{ route('stockout.create') }}" class="btn btn-primary">Remove Stock</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th>Product</th>
                <th>Customer</th>
                <th>Quantity</th>
                <th>Date</th>
                <th>Note</th>
            </tr>

            @foreach($stockOuts as $stock)
            <tr>
                <td>{{ $stock->product->name ?? '' }}</td>
                <td>{{ $stock->customer->name ?? 'No Customer' }}</td>
                <td>{{ $stock->quantity }}</td>
                <td>{{ $stock->date }}</td>
                <td>{{ $stock->note }}</td>
            </tr>
            @endforeach
        </table>
    </div>
</div>
@endsection