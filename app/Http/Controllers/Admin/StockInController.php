<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StockIn;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Suppliers;
use Illuminate\Http\Request;

class StockInController extends Controller
{
    public function index()
    {
        $stockIns = StockIn::with('product', 'supplier')->latest()->get();
        return view('admin.stock_in.index', compact('stockIns'));
    }

    public function create()
    {
        return view('admin.stock_in.create', [
            'products' => Product::all(),
            'suppliers' => Suppliers::all()
        ]);
    }

    public function store(Request $req)
    {
        StockIn::create($req->all());

        $product = Product::find($req->product_id);
        $product->quantity += $req->quantity;
        $product->save();

        return redirect()->route('stockin.index')->with('success', 'Stock Added');
    }
}
