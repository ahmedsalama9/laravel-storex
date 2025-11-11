<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'title',
        'short_desc',
        'long_desc',
        'price',
        'discount'
    ];


    public function images() {
        return $this->hasMany(ProductImages::class);
    }
    
    public function productDetail() {
        return $this-> hasMany(ProductDetail::class);
    }

    public function productVariation() {
        return $this-> hasMany(ProductVariation::class);
    }

    public function productFeatures() {
        return $this->hasMany(ProductFeatures::class);
    }
}
