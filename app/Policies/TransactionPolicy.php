<?php

namespace App\Policies;

use App\Models\Transaction;
use App\Models\User;

class TransactionPolicy
{
    public function view(User $user, Transaction $transaction): bool
    {
        return $user->id === $transaction->borrower_id
            || $user->id === $transaction->lender_id
            || $user->isAdmin();
    }
}