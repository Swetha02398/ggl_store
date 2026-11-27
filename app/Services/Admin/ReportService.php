<?php

namespace App\Services\Admin;

class ReportService
{
    public function generateOrderSummary(?string $startDate = null, ?string $endDate = null): array
    {
        return [
            'total_sales' => 0,
            'total_orders' => 0,
            'pending_orders' => 0,
        ];
    }
}
