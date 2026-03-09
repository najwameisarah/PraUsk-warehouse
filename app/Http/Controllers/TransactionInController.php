<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\TransactionIn; // Ini Model
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionInController extends Controller // Nama Class harus beda!
{
    public function index() {
        $products = Product::all();
        // Variabel ini harus sama dengan yang di @foreach file Blade
        $transaction_ins = TransactionIn::with('product')->latest()->get(); 
        return view('transactions.in.index', compact('products', 'transaction_ins'));
    }

    public function store(Request $request)
    {
    $request->validate([
        'product_id' => 'required|exists:products,id',
        'qty' => 'required|numeric|min:1',
    ]);

    // Ambil data produk buat tau siapa supplier-nya
    $product = \App\Models\Product::findOrFail($request->product_id);

    \App\Models\TransactionIn::create([
    'product_id'  => $request->product_id,
    'supplier_id' => $product->supplier_id,
    'user_id'     => Auth::id(),
    'qty'         => $request->qty,
    'note'        => $request->note,
    'datetime'    => now(), // TAMBAHIN INI BIAR DATABASE GAK MARAH
]);

    $product->increment('stock', $request->qty);

    return back()->with('success', 'Stok berhasil ditambah!');
    }
}