<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Botble\Ecommerce\Models\Product;

class ProductPriceHistory extends Model
{
    protected $table = 'ec_product_price_history';

    protected $fillable = [
        'product_id',
        'price',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the product that owns the price history.
     */
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
} 