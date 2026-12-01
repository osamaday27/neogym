<?php

namespace App\Policies;

use App\Models\Gym\SalesTransaction;
use App\Support\GymPermissions;
use App\User;

class SalesTransactionPolicy
{
    /** Invoices may be viewed by finance staff, or by the salesperson who issued them. */
    public function view(User $user, SalesTransaction $invoice): bool
    {
        return $user->can(GymPermissions::FINANCE)
            || ($user->can(GymPermissions::SUBSCRIPTIONS) && (int) $invoice->sales_user_id === (int) $user->id);
    }
}
