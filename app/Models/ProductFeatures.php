<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductFeatures extends Model
{
    protected $fillable = [
        'product_id',
        'features',
    ];

    public function product() {
        return $this->belongsTo(Product::class);
    }

}
