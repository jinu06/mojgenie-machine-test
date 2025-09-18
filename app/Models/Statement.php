<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Statement extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'amount',
        'balance_after',
        'counterparty_id',
        'reference'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function counterparty()
    {
        return $this->belongsTo(User::class, 'counterparty_id');
    }
}
