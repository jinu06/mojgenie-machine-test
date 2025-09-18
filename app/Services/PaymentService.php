<?php

namespace App\Services;

class PaymentService
{
    public function makeDeposit(int $amount): string
    {
        $user = auth()->user();
        $user->increment('balance', $amount);    // Increment the balance atomically to avoid race conditions
        return number_format($user->fresh()->balance, 2);  // Return the fresh balance from the database
    }

    public function makeWithdrawel(int $amount): string
    {
        $user = auth()->user();
        $user->decrement('balance', $amount);    // Increment the balance atomically to avoid race conditions
        return number_format($user->fresh()->balance, 2);  // Return the fresh balance from the database
    }
}
