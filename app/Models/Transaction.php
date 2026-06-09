<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'date',
    'type',
    'cash_account_id',
    'transaction_category_id',
    'user_id',
    'amount',
    'description',
    'recorded_at',
])]
class Transaction extends Model
{
    protected function casts(): array
    {
        return [
            'date' => 'date',
            'recorded_at' => 'datetime',
            'amount' => 'decimal:2',
        ];
    }

    public function cashAccount(): BelongsTo
    {
        return $this->belongsTo(CashAccount::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(TransactionCategory::class, 'transaction_category_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
