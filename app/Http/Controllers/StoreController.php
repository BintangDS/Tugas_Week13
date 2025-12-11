<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    // Middleware to check authentication
    public function __construct()
    {
        // Middleware check for all methods
    }

    // Get user from session
    private function getAuthUser()
    {
        return session('user');
    }

    // List all stores
    public function index()
    {
        $user = $this->getAuthUser();
        if (!$user) return redirect('/login');

        $stores = Store::where('user_id', $user->id)->get();
        return view('stores.index', compact('stores'));
    }

    // Show create form
    public function create()
    {
        $user = $this->getAuthUser();
        if (!$user) return redirect('/login');

        return view('stores.create');
    }

    // Store new store
    public function store(Request $request)
    {
        $user = $this->getAuthUser();
        if (!$user) return redirect('/login');

        $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'phone' => 'nullable|string'
        ]);

        Store::create([
            'user_id' => $user->id,
            'name' => $request->name,
            'description' => $request->description,
            'address' => $request->address,
            'city' => $request->city,
            'phone' => $request->phone
        ]);

        return redirect('/stores')->with('success', 'Toko berhasil ditambahkan');
    }

    // Show edit form
    public function edit(Store $store)
    {
        $user = $this->getAuthUser();
        if (!$user || $store->user_id != $user->id) {
            return redirect('/stores');
        }

        return view('stores.edit', compact('store'));
    }

    // Update store
    public function update(Request $request, Store $store)
    {
        $user = $this->getAuthUser();
        if (!$user || $store->user_id != $user->id) {
            return redirect('/stores');
        }

        $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'phone' => 'nullable|string'
        ]);

        $store->update($request->all());
        return redirect('/stores')->with('success', 'Toko berhasil diperbarui');
    }

    // Delete store
    public function destroy(Store $store)
    {
        $user = $this->getAuthUser();
        if (!$user || $store->user_id != $user->id) {
            return redirect('/stores');
        }

        $store->delete();
        return redirect('/stores')->with('success', 'Toko berhasil dihapus');
    }
}
