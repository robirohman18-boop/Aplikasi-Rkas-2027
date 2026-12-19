<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionDetail extends Model
{
    protected $guarded = [];

    protected static function booted(): void
    {
        static::saving(fn (self $d) => $d->amount = round((float) $d->volume * (float) $d->unit_price, 2));
    }

    public function transaction() { return $this->belongsTo(Transaction::class); }

    public function budgetDetail() { return $this->belongsTo(BudgetDetail::class); }

    public function activity() { return $this->belongsTo(Activity::class); }

    public function account() { return $this->belongsTo(BudgetAccount::class, 'budget_account_id'); }
}
