<?php

namespace App\Policies\Admin;

use App\Models\Admin\Admin;

class AdminPolicy
{
    public function manage(Admin $admin): bool
    {
        return $admin->hasRole('super_admin');
    }
}
