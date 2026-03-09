<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'category_id', 'supplier_id', 'stock'];

    // Relasi: Produk ini milik sebuah kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    // Relasi ke Transaksi Masuk
    public function transactionIns()
    {
        return $this->hasMany(TransactionIn::class);
    }

    // Relasi ke Transaksi Keluar
    public function transactionOuts()
    {
        return $this->hasMany(TransactionOut::class);
    }
}
