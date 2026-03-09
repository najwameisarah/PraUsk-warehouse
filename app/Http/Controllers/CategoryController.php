<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index() {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    public function store(Request $request) {
        $request->validate(['name_category' => 'required|unique:categories']);
        Category::create($request->all());
        return back()->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
    // 1. Validasi input
    $request->validate([
        'name_category' => 'required'
    ]);

    // 2. Cari data kategori berdasarkan ID
    $category = \App\Models\Category::findOrFail($id);

    // 3. Update datanya
    $category->update([
        'name_category' => $request->name_category
    ]);

    // 4. Balik ke halaman sebelumnya dengan pesan sukses
    return back()->with('success', 'Kategori berhasil diperbarui!');
    }
    public function destroy(Category $category) {
        $category->delete();
        return back()->with('success', 'Kategori berhasil dihapus!');
    }
}
