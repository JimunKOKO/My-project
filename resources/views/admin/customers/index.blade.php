@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Customers</h3>
    <a href="{{ route('customers.create') }}" class="btn btn-primary">Add Customer</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th width="100">Action</th>
            </tr>

            @foreach($customers as $customer)
            <tr>
                <td>{{ $customer->name }}</td>
                <td>{{ $customer->email }}</td>
                <td>{{ $customer->phone }}</td>
                <td>{{ $customer->address }}</td>
                <td>
                    @if (auth()->user()->role == 'admin')
                    <a href="{{ route('customers.delete', $customer->id) }}" class="btn btn-danger btn-sm"
                       onclick="return confirm('Delete?')">Delete</a>
                    @endif
                </td>
            </tr>
            @endforeach
        </table>
    </div>
</div>
@endsection