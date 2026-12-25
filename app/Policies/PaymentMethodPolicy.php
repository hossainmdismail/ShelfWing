<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class PaymentMethodPolicy extends BuyerPolicy
{
    public function viewAny(User $user): bool
    {
        return parent::viewAny($user) && DB::table('buyer_finance_access')->where('user_id', $user->id)->exists();
    }
}
