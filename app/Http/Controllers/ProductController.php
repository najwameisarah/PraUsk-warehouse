<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index() {
        $products = Product::with('category', 'supplier')->get();
        $categories = Category::all();
        $suppliers = Supplier::all();
        return view('products.index', compact('products', 'categories', 'suppliers'));
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'supplier_id' => 'required'
        ]);
        Product::create($request->all()); // default stock di migration adalah 0
        return back()->with('success', 'Produk baru berhasil didaftarkan!');
    }

    public function update(Request $request, $id)
{
    // 1. Validasi semua input yang dikirim dari form modal
    $request->validate([
        'name' => 'required|string|max:255',
        'category_id' => 'required|exists:categories,id',
        'supplier_id' => 'required|exists:suppliers,id',
        'stock' => 'required|numeric|min:0', // Pastikan stok divalidasi juga
    ]);

    // 2. Cari data barangnya, kalau gak ada kasih error 404
    $product = \App\Models\Product::findOrFail($id);

    // 3. Update data barang ke database
    $product->update([
        'name' => $request->name,
        'category_id' => $request->category_id,
        'supplier_id' => $request->supplier_id,
        'stock' => $request->stock, // Ini yang masukin perubahan stoknya
    ]);

    // 4. Balik ke halaman sebelumnya dengan pesan sukses
    return back()->with('success', 'Data barang dan stok berhasil diperbarui!');
    }

    public function destroy($id)
    {
    // 1. Cari barangnya, kalau gak ada langsung mental ke 404
    $product = \App\Models\Product::findOrFail($id);

    // 2. Eksekusi hapus
    $product->delete();

    // 3. Balik ke halaman master barang dengan pesan sukses
    return back()->with('success', 'Barang berhasil dihapus dari sistem!');
    }
}
