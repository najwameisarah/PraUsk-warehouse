<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionOut extends Model
{
    protected $fillable = ['product_id', 'user_id', 'qty', 'destination', 'datetime'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
