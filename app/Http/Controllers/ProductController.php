<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        if (!session('user')) {
            return redirect('/login');
        }
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        if (!session('user')) {
            return redirect('/login');
        }
        return view('products.create');
    }

    public function store(Request $request)
    {
        if (!session('user')) {
            return redirect('/login');
        }
        Product::create($request->all());
        return redirect('/products');
    }

    public function edit(Product $product)
    {
        if (!session('user')) {
            return redirect('/login');
        }
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        if (!session('user')) {
            return redirect('/login');
        }
        $product->update($request->all());
        return redirect('/products');
    }

    public function destroy(Product $product)
    {
        if (!session('user')) {
            return redirect('/login');
        }
        $product->delete();
        return redirect('/products');
    }
}