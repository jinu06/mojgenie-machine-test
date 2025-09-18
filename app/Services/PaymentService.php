<?php

namespace App\Services;

use App\Models\Statement;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public function makeDeposit(int $amount): string
    {
        return DB::transaction(function () use ($amount) {
            $user = auth()->user();
            $user->increment('balance', $amount);    // Increment the balance atomically to avoid race conditions
            $balance = $user->fresh()->balance;  //  the fresh balance from the database

            $this->markStatement([
                'user_id' => $user->id,
                'type' => 'credit',
                'amount' => $amount,
                'balance_after' => $balance,
                'reference' => 'deposit'
            ]);

            return number_format($balance, 2);
        });
    }

    public function makeWithdrawel(int $amount): string
    {
        return DB::transaction(function () use ($amount) {

            $user = auth()->user();
            $user->decrement('balance', $amount);    // Increment the balance atomically to avoid race conditions
            $balance = $user->fresh()->balance;  //  the fresh balance from the database
            $this->markStatement([
                'user_id' => $user->id,
                'type' => 'debit',
                'amount' => $amount,
                'balance_after' => $balance,
                'reference' => 'withdraw'
            ]);
            return number_format($balance, 2); // Return the fresh balance from the database
        });
    }

    public function transfer($amount, $email)
    {
        return DB::transaction(function () use ($amount, $email) {
            $payer = auth()->user();
            $counterparty = User::where('email', $email)->firstOrFail();

            $payer->decrement('balance', $amount);

            $payerBalance = $payer->fresh()->balance;  //  the fresh balance from the database
            $this->markStatement([
                'user_id' => $payer->id,
                'type' => 'debit',
                'amount' => $amount,
                'balance_after' => $payerBalance,
                'reference' => 'transfer',
                'counterparty_id' => $counterparty->id
            ]);

            $counterparty->increment('balance', $amount);
            $cpBalance = $counterparty->fresh()->balance;


            $this->markStatement([
                'user_id' => $counterparty->id,
                'type' => 'credit',
                'amount' => $amount,
                'balance_after' => $cpBalance,
                'reference' => 'transfer',
                'counterparty_id' => $payer->id
            ]);


            return number_format($payerBalance, 2); // return the payer balance
        });
    }

    private function markStatement(array $data)
    {
        return Statement::create($data);
    }
}
