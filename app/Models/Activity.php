<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Activity extends Model
{
    use BelongsToSchool, SoftDeletes;

    protected $guarded = [];

    protected $casts = ['start_date' => 'date', 'end_date' => 'date'];

    public function program() { return $this->belongsTo(Program::class); }

    public function subActivities() { return $this->hasMany(SubActivity::class); }

    public function budgetDetails() { return $this->hasMany(BudgetDetail::class); }

    public function transactionDetails() { return $this->hasMany(TransactionDetail::class); }

    /** Anggaran aktif kegiatan (dihitung dari rincian). */
    public function budgetTotal(): float
    {
        return (float) $this->budgetDetails()->where('is_active', true)->sum('amount');
    }

    /** Realisasi = SUM transaksi sah. */
    public function realizationTotal(): float
    {
        return (float) $this->transactionDetails()
            ->whereHas('transaction', fn ($q) => $q->where('status', 'sah')->where('type', 'pengeluaran'))
            ->sum('amount');
    }
}
