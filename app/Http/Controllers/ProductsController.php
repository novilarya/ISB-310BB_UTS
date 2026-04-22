<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Products;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ProductsController extends Controller
{
    public function index()
    {
        return view('dashboard', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required',
            'kode_produk' => 'required|unique:products,kode_produk',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
        ]);

        $products = Products::create([
            'id_user' => User::getId(),
            'nama_produk' => $request->nama_produk,
            'kode_produk' => $request->kode_produk,
            'stok' => $request->stok,
            'harga' => $request->harga
        ]);

        return redirect()->route('dashboard.index')->with('success', 'Produk berhasil ditambah!');
    }

    public function update(Request $request, $kode_produk)
    {
        $product = Products::where('kode_produk', $kode_produk)->firstOrFail();

        $product->update($request->except('id_user'));

        return redirect()->route('dashboard.index')->with('success', 'Produk diperbarui!');
    }

    public function destroy($kode_produk)
    {
        $product = Products::where('kode_produk', $kode_produk)->firstOrFail();
        
        $product->delete();
        
        return redirect()->route('dashboard.index')->with('success', 'Produk dihapus!');
    }
}
