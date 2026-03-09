<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\TransactionOut;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionOutController extends Controller
{
    public function index() 
    {
        $products = Product::where('stock', '>', 0)->get(); // Cuma ambil barang yang ada isinya
        $transaction_outs = TransactionOut::with(['product', 'user'])->latest()->get();
        
        return view('transactions.out.index', compact('products', 'transaction_outs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|numeric|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        // --- VALIDASI STOK (Biar gak minus) ---
        if ($product->stock < $request->qty) {
            return back()->with('error', 'Stok tidak cukup! Sisa stok: ' . $product->stock);
        }

        // 1. Simpan Transaksi Keluar
        TransactionOut::create([
            'product_id' => $request->product_id,
            'user_id'    => Auth::id(), 
            'qty'        => $request->qty,
            'note'       => $request->note,
            'datetime'   => now(), // Samain kayak barang masuk tadi
        ]);

        // 2. KURANGI STOK
        $product->decrement('stock', $request->qty);

        return back()->with('success', 'Barang keluar berhasil dicatat!');
    }
}