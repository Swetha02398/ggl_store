<?php

namespace App\Services\Shared;

use App\Models\Shared\ProductVariant;
use Illuminate\Support\Facades\DB;

class StockService
{
    /**
     * Check if a product variant has sufficient stock.
     */
    public function checkAvailability(int $variantId, int $quantity): bool
    {
        $variant = ProductVariant::find($variantId);
        return $variant && $variant->stock >= $quantity;
    }

    /**
     * Atomically decrement variant stock to prevent overselling.
     */
    public function decrementStock(int $variantId, int $quantity): bool
    {
        if ($quantity <= 0) {
            return true;
        }

        $affected = DB::table('product_variants')
            ->where('id', $variantId)
            ->where('stock', '>=', $quantity)
            ->decrement('stock', $quantity);

        return $affected > 0;
    }

    /**
     * Restore stock upon order cancellation or failed payment.
     */
    public function restoreStock(int $variantId, int $quantity): bool
    {
        if ($quantity <= 0) {
            return true;
        }

        return DB::table('product_variants')
            ->where('id', $variantId)
            ->increment('stock', $quantity) > 0;
    }
}
