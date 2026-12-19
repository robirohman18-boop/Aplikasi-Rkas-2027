<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BudgetDetail extends Model
{
    use Auditable, BelongsToSchool, SoftDeletes;

    protected $guarded = [];

    protected $casts = ['is_active' => 'boolean', 'volume' => 'decimal:2', 'unit_price' => 'decimal:2', 'amount' => 'decimal:2'];

    protected static function booted(): void
    {
        // Jumlah Anggaran = Volume x Harga Satuan
        static::saving(function (self $d) {
            $d->amount = round((float) $d->volume * (float) $d->unit_price, 2);
        });

        static::saved(fn (self $d) => $d->plan?->recalculateTotal());
        static::deleted(fn (self $d) => $d->plan?->recalculateTotal());
    }

    public function plan() { return $this->belongsTo(BudgetPlan::class, 'budget_plan_id'); }

    public function program() { return $this->belongsTo(Program::class); }

    public function activity() { return $this->belongsTo(Activity::class); }

    public function subActivity() { return $this->belongsTo(SubActivity::class); }

    public function account() { return $this->belongsTo(BudgetAccount::class, 'budget_account_id'); }

    public function fundingSource() { return $this->belongsTo(FundingSource::class); }

    public function transactionDetails() { return $this->hasMany(TransactionDetail::class); }
}
