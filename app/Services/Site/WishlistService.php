<?php

namespace App\Services\Site;

use App\Models\Shared\Product;
use App\Models\Site\Wishlist;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class WishlistService
{
    /**
     * Get the active criteria array for querying wishlists.
     */
    protected function getActiveCriteria(): array
    {
        $userId = Auth::guard('web')->id();
        if ($userId) {
            return ['user_id' => $userId];
        }

        return ['session_id' => Session::getId()];
    }

    /**
     * Get all wishlist items with products for current user or guest.
     */
    public function getItems(): Collection
    {
        $criteria = $this->getActiveCriteria();

        return Wishlist::where($criteria)
            ->with(['product.primaryImage', 'product.variants', 'product.category'])
            ->latest()
            ->get();
    }

    /**
     * Get list of wishlisted product IDs.
     */
    public function getProductIds(): array
    {
        $criteria = $this->getActiveCriteria();

        return Wishlist::where($criteria)->pluck('product_id')->toArray();
    }

    /**
     * Get total count of wishlist items.
     */
    public function count(): int
    {
        $criteria = $this->getActiveCriteria();

        return Wishlist::where($criteria)->count();
    }

    /**
     * Check if a product is in the active wishlist.
     */
    public function has(int $productId): bool
    {
        $criteria = $this->getActiveCriteria();
        $criteria['product_id'] = $productId;

        return Wishlist::where($criteria)->exists();
    }

    /**
     * Toggle a product in/out of the wishlist.
     */
    public function toggle(int $productId): array
    {
        $product = Product::find($productId);
        if (!$product) {
            return [
                'success' => false,
                'message' => 'Product not found.',
                'in_wishlist' => false,
                'count' => $this->count(),
            ];
        }

        $criteria = $this->getActiveCriteria();
        $criteria['product_id'] = $productId;

        $existing = Wishlist::where($criteria)->first();

        if ($existing) {
            $existing->delete();
            return [
                'success' => true,
                'in_wishlist' => false,
                'count' => $this->count(),
                'message' => "'{$product->name}' removed from your wishlist.",
            ];
        }

        Wishlist::create($criteria);

        return [
            'success' => true,
            'in_wishlist' => true,
            'count' => $this->count(),
            'message' => "'{$product->name}' added to your wishlist!",
        ];
    }

    /**
     * Remove a product from wishlist.
     */
    public function remove(int $productId): array
    {
        $criteria = $this->getActiveCriteria();
        $criteria['product_id'] = $productId;

        Wishlist::where($criteria)->delete();

        return [
            'success' => true,
            'count' => $this->count(),
            'message' => 'Item removed from wishlist.',
        ];
    }

    /**
     * Clear all items in wishlist.
     */
    public function clear(): void
    {
        $criteria = $this->getActiveCriteria();
        Wishlist::where($criteria)->delete();
    }

    /**
     * Merge guest session wishlist into customer's permanent account upon login/register.
     */
    public function mergeSessionWishlistIntoUser(int $userId, string $sessionId): void
    {
        $sessionItems = Wishlist::where('session_id', $sessionId)->get();
        if ($sessionItems->isEmpty()) {
            return;
        }

        foreach ($sessionItems as $item) {
            $exists = Wishlist::where('user_id', $userId)
                ->where('product_id', $item->product_id)
                ->exists();

            if (!$exists) {
                $item->update([
                    'user_id' => $userId,
                    'session_id' => null,
                ]);
            } else {
                $item->delete();
            }
        }
    }
}
