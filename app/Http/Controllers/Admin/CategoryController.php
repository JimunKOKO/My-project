<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Catgories;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories =  Catgories::latest()->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $req)
    {
        $req->validate([
            'name' => 'required'
        ]);

        Catgories::create($req->all());

        return redirect()->route('categories.index')->with('success', 'Added');
    }

    public function edit($id)
    {
        $category = Catgories::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $req, $id)
    {
        $category = Catgories::findOrFail($id);
        $category->update($req->all());

        return redirect()->route('categories.index')->with('success', 'Updated');
    }

    public function delete($id)
    {
        Catgories::findOrFail($id)->delete();
        return back()->with('success', 'Deleted');
    }
}
