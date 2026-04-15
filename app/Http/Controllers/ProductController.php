<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // public function index() {
    //     $categories = Category::with('products')->get();
    //     return view('products.index', compact('categories'));
    // }

     // LIST
    public function index()
    {
        $products = Product::with('category')->get();
        return view('products.index', compact('products'));
    }

    // SHOW CREATE FORM
    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id'
        ]);

        Product::create($request->all());

        return redirect()->route('products.index')
                            ->with('success', 'Product created successfully.');
    }

    // SHOW EDIT FORM
    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    // UPDATE
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'category_id' => 'required'
        ]);

        $product->update($request->all());

        return redirect()->route('products.index')
                            ->with('success', 'Product updated successfully.');
    }

    // DELETE
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')
                            ->with('success', 'Product deleted successfully.');
    }
}