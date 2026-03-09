<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index() {
        $suppliers = Supplier::all();
        return view('suppliers.index', compact('suppliers'));
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'address' => 'required'
        ]);

        Supplier::create($request->all());
        return back()->with('success', 'Supplier baru berhasil ditambahkan!');
    }

    public function destroy(Supplier $supplier) {
        $supplier->delete();
        return back()->with('success', 'Supplier berhasil dihapus!');
    }
}
