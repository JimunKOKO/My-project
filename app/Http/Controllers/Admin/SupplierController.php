<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use App\Models\Suppliers;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Suppliers::latest()->get();
        return view('admin.suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('admin.suppliers.create');
    }

    public function store(Request $req)
    {
        Suppliers::create($req->all());
        return redirect()->route('suppliers.index')->with('success', 'Added');
    }

    public function delete($id)
    {
        Suppliers::findOrFail($id)->delete();
        return back()->with('success', 'Deleted');
    }
}
