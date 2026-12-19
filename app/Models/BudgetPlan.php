<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BudgetPlan extends Model
{
    use Auditable, BelongsToSchool, SoftDeletes;

    public const STATUSES = ['draft', 'diajukan', 'pemeriksaan', 'ditolak', 'disetujui', 'disahkan'];

    protected $guarded = [];

    protected $casts = ['total_amount' => 'decimal:2', 'approved_at' => 'datetime'];

    public function fiscalYear() { return $this->belongsTo(FiscalYear::class); }

    public function details() { return $this->hasMany(BudgetDetail::class); }

    public function revisions() { return $this->hasMany(BudgetRevision::class); }

    public function approvals() { return $this->morphMany(Approval::class, 'approvable'); }

    public function creator() { return $this->belongsTo(User::class, 'created_by'); }

    /** Total Anggaran = SUM seluruh rincian aktif. */
    public function recalculateTotal(): void
    {
        $this->update(['total_amount' => $this->details()->where('is_active', true)->sum('amount')]);
    }
}
