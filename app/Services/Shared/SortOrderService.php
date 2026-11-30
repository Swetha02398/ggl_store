<?php

namespace App\Services\Shared;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Closure;

class SortOrderService
{
    /**
     * Resolve sort_order on creating a new record.
     * If the desired sort_order is already taken in the given scope,
     * the existing conflicting record is moved to the next available slot.
     */
    public static function resolveStoreOrder(string $modelClass, ?int $desiredOrder, ?Closure $scopeCallback = null): int
    {
        return DB::transaction(function () use ($modelClass, $desiredOrder, $scopeCallback) {
            $maxOrder = self::getMaxOrder($modelClass, $scopeCallback);

            if ($desiredOrder === null || $desiredOrder <= 0) {
                return $maxOrder + 1;
            }

            $query = $modelClass::where('sort_order', $desiredOrder);
            if ($scopeCallback) {
                $scopeCallback($query);
            }
            $conflicting = $query->first();

            if ($conflicting) {
                // Move conflicting record to next available slot (max + 1)
                $conflicting->sort_order = $maxOrder + 1;
                $conflicting->save();
            }

            return $desiredOrder;
        });
    }

    /**
     * Resolve sort_order swap on updating an existing record.
     * If the new order is different from the old order, and another record in the same scope
     * already has this sort_order, they swap values directly!
     */
    public static function resolveUpdateOrder(Model $model, ?int $newOrder, ?Closure $scopeCallback = null): int
    {
        return DB::transaction(function () use ($model, $newOrder, $scopeCallback) {
            $oldOrder = (int) $model->sort_order;
            $modelClass = get_class($model);
            $maxOrder = self::getMaxOrder($modelClass, $scopeCallback);

            if ($newOrder === null || $newOrder <= 0) {
                $newOrder = $oldOrder > 0 ? $oldOrder : ($maxOrder + 1);
            }

            if ($newOrder === $oldOrder) {
                return $newOrder;
            }

            // Find conflicting record(s) in scope
            $query = $modelClass::where('id', '!=', $model->id)
                ->where('sort_order', $newOrder);

            if ($scopeCallback) {
                $scopeCallback($query);
            }

            $conflictingRecords = $query->get();

            if ($conflictingRecords->isNotEmpty()) {
                $first = $conflictingRecords->shift();

                // Conflicting record gets the old order of the record being edited
                $targetForConflicting = $oldOrder > 0 ? $oldOrder : ($maxOrder + 1);
                $first->sort_order = $targetForConflicting;
                $first->save();

                // Clean up any remaining duplicate records in the scope
                $currMax = self::getMaxOrder($modelClass, $scopeCallback);
                foreach ($conflictingRecords as $extra) {
                    $currMax++;
                    $extra->sort_order = $currMax;
                    $extra->save();
                }
            }

            return $newOrder;
        });
    }

    /**
     * Get the current maximum sort_order in scope.
     */
    public static function getMaxOrder(string $modelClass, ?Closure $scopeCallback = null): int
    {
        $query = $modelClass::query();
        if ($scopeCallback) {
            $scopeCallback($query);
        }
        return (int) ($query->max('sort_order') ?? 0);
    }
}
