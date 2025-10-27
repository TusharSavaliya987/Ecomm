<?php

namespace Botble\Ecommerce\Services;

use Botble\Ecommerce\Models\Product;
use Botble\Ecommerce\Models\ProductPriceHistory;

class ProductPriceHistoryService
{
    public function store(Product $product, float $oldPrice): void
    {
        ProductPriceHistory::create([
            'product_id' => $product->id,
            'price' => $oldPrice,
        ]);
    }

    public function getHistory(int $productId)
    {
        return ProductPriceHistory::where('product_id', $productId)
            ->orderBy('created_at', 'desc')
            ->get();
    }
} 