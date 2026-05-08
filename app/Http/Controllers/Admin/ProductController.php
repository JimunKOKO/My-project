<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Catgories;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->get();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Catgories::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $req)
    {
        $data = $req->validate([
            'category_id' => 'required',
            'name' => 'required',
            'sku' => 'required|unique:products',
            'price' => 'required',
            'quantity' => 'required',
            'image' => 'nullable|image',
            'description' => 'nullable',
            'status' => 'required'
        ]);

        if ($req->hasFile('image')) {
            $file = $req->file('image');
            $name = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/products'), $name);
            $data['image'] = 'uploads/products/' . $name;
        }

        Product::create($data);

        return redirect()->route('products.index')->with('success', 'Added');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Catgories::all();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $req, $id)
    {
        $product = Product::findOrFail($id);

        $data = $req->validate([
            'category_id' => 'required',
            'name' => 'required',
            'sku' => 'required|unique:products,sku,' . $id,
            'price' => 'required',
            'quantity' => 'required',
            'image' => 'nullable|image',
            'description' => 'nullable',
            'status' => 'required'
        ]);

        if ($req->hasFile('image')) {
            $file = $req->file('image');
            $name = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/products'), $name);
            $data['image'] = 'uploads/products/' . $name;
        }

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Updated');
    }

    public function delete($id)
    {
        Product::findOrFail($id)->delete();
        return back()->with('success', 'Deleted');
    }
}
