<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{

    public function index()
    {
        $categories = Category::all();
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }


public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'type' => 'required|in:income,expenses',
    ]);

    Category::create([
        'name' => $request->name,
        'type' => $request->type,
    ]);

    return redirect()->route('admin.categories.index')->with('success', 'Category Created Successfully!');
}

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $category = Category::findOrFail($id);
        return view ('admin.categories.edit', compact('category'));
    }

public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'type' => 'required|in:income,expenses',
    ]);

    $category = Category::findOrFail($id);
    $category->update([
        'name' => $request->name,
        'type' => $request->type,
    ]);

    return redirect()->route('admin.categories.index')->with('success', 'Category Updated Successfully!');
} 

public function destroy($id)
{
    $category = Category::findOrFail($id);
    $category->delete();

    return redirect()->route('admin.categories.index')->with('success', 'Category Deleted Successfully!');
}
}
