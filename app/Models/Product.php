<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'adminID',
        'brand',
        'model_name',
        'category',
        'description',
        'price',
        'stock',
        'status',
    ];

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function mainImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_main', true);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'adminID');
    }
}
