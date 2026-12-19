<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use Auditable, BelongsToSchool, SoftDeletes;

    protected $guarded = [];

    protected $casts = ['date' => 'date', 'cancelled_at' => 'datetime', 'over_budget_approved' => 'boolean'];

    public function scopeValid($q)
    {
        return $q->where('status', 'sah')->where('type', 'pengeluaran');
    }

    public function details() { return $this->hasMany(TransactionDetail::class); }

    public function documents() { return $this->hasMany(TransactionDocument::class); }

    public function vendor() { return $this->belongsTo(Vendor::class); }

    public function fundingSource() { return $this->belongsTo(FundingSource::class); }

    public function fiscalYear() { return $this->belongsTo(FiscalYear::class); }
}
