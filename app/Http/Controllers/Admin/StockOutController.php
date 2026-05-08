<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StockOut;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Customers;
use Illuminate\Http\Request;

class StockOutController extends Controller
{
    public function index()
    {
        $stockOuts = StockOut::with('product', 'customer')->latest()->get();
        return view('admin.stock_out.index', compact('stockOuts'));
    }

    public function create()
    {
        return view('admin.stock_out.create', [
            'products' => Product::all(),
            'customers' => Customers::all()
        ]);
    }

    public function store(Request $req)
    {
        $product = Product::find($req->product_id);

        if ($req->quantity > $product->quantity) {
            return back()->with('error', 'Not enough stock');
        }

        StockOut::create($req->all());

        $product->quantity -= $req->quantity;
        $product->save();

        return redirect()->route('stockout.index')->with('success', 'Stock Removed');
    }
}
