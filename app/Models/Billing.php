<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Billing extends Model
{
    protected $fillable = [
        'customerID',
        'address',
        'apartment',
        'city',
        'country',
        'zipcode',
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customerID');
    }
}
