<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Catgories;
use App\Models\Customers;
use App\Models\Product;
use App\Models\Suppliers;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
     public function index(){
        $products = Product::count();
        $categories = Catgories::count();
        $customers = Customers::count();
        $suppliers = Suppliers::count();

        return view('admin.dashboard', compact('products' , 'categories', 'customers', 'suppliers'));
    }
}
