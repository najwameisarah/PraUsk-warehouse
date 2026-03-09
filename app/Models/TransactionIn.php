<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionIn extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id', 
        'supplier_id', 
        'user_id', // TAMBAHIN INI
        'qty', 
        'note',    // TAMBAHIN INI
        'datetime'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    // Tambahin relasi user biar bisa nampilin nama petugas di tabel nanti
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}