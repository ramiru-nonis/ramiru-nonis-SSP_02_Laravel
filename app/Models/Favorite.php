<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    protected $fillable = [
        'customerID',
        'productID',
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customerID');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'productID');
    }
}
