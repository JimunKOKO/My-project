<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Customers;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customers::latest()->get();
        return view('admin.customers.index', compact('customers'));
    }

    public function create()
    {
        return view('admin.customers.create');
    }

    public function store(Request $req)
    {
        Customers::create($req->all());
        return redirect()->route('customers.index')->with('success', 'Added');
    }

    public function delete($id)
    {
        Customers::findOrFail($id)->delete();
        return back()->with('success', 'Deleted');
    }
}
