<?php

namespace App\Policies;

use App\Models\Gym\SalesTransaction;
use App\Support\GymPermissions;
use App\User;

class SalesTransactionPolicy
{
    /**
     * Finance staff see every invoice. Subscription sellers see invoices they issued,
     * plus legacy invoices with no recorded salesperson (sales_user_id NULL).
     */
    public function view(User $user, SalesTransaction $invoice): bool
    {
        if ($user->can(GymPermissions::FINANCE)) {
            return true;
        }

        return $user->can(GymPermissions::SUBSCRIPTIONS)
            && ($invoice->sales_user_id === null || (int) $invoice->sales_user_id === (int) $user->id);
    }
}
