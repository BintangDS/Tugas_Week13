<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use App\Models\Store;
use App\Models\Product;
use Illuminate\Http\Request;

class StockController extends Controller
{
    // Get user from session
    private function getAuthUser()
    {
        return session('user');
    }

    // List all stocks
    public function index()
    {
        $user = $this->getAuthUser();
        if (!$user) return redirect('/login');

        $stocks = Stock::whereHas('store', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->with('store', 'product')->get();

        return view('stocks.index', compact('stocks'));
    }

    // Show create form
    public function create()
    {
        $user = $this->getAuthUser();
        if (!$user) return redirect('/login');

        $stores = Store::where('user_id', $user->id)->get();
        $products = Product::all();

        return view('stocks.create', compact('stores', 'products'));
    }

    // Store new stock
    public function store(Request $request)
    {
        $user = $this->getAuthUser();
        if (!$user) return redirect('/login');

        $request->validate([
            'store_id' => 'required|exists:stores,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:0',
            'sku' => 'nullable|string|unique:stocks',
            'notes' => 'nullable|string'
        ]);

        // Check if store belongs to user
        $store = Store::find($request->store_id);
        if ($store->user_id != $user->id) {
            return redirect('/stocks');
        }

        // Check if stock already exists
        $existing = Stock::where('store_id', $request->store_id)
            ->where('product_id', $request->product_id)
            ->first();

        if ($existing) {
            $existing->quantity += $request->quantity;
            $existing->save();
        } else {
            Stock::create($request->all());
        }

        return redirect('/stocks')->with('success', 'Stok berhasil ditambahkan');
    }

    // Show edit form
    public function edit(Stock $stock)
    {
        $user = $this->getAuthUser();
        if (!$user || $stock->store->user_id != $user->id) {
            return redirect('/stocks');
        }

        $stores = Store::where('user_id', $user->id)->get();
        $products = Product::all();

        return view('stocks.edit', compact('stock', 'stores', 'products'));
    }

    // Update stock
    public function update(Request $request, Stock $stock)
    {
        $user = $this->getAuthUser();
        if (!$user || $stock->store->user_id != $user->id) {
            return redirect('/stocks');
        }

        $request->validate([
            'store_id' => 'required|exists:stores,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:0',
            'sku' => 'nullable|string|unique:stocks,sku,' . $stock->id,
            'notes' => 'nullable|string'
        ]);

        $stock->update($request->all());
        return redirect('/stocks')->with('success', 'Stok berhasil diperbarui');
    }

    // Delete stock
    public function destroy(Stock $stock)
    {
        $user = $this->getAuthUser();
        if (!$user || $stock->store->user_id != $user->id) {
            return redirect('/stocks');
        }

        $stock->delete();
        return redirect('/stocks')->with('success', 'Stok berhasil dihapus');
    }
}
