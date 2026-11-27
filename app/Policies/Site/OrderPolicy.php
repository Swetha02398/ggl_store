<?php

namespace App\Policies\Site;

use App\Models\Shared\User;
use App\Models\Shared\Order;

class OrderPolicy
{
    public function view(User $user, Order $order): bool
    {
        return $user->id === $order->user_id;
    }
}
