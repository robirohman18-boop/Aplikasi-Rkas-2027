<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class BudgetRevision extends Model
{
    use Auditable, BelongsToSchool;

    protected $guarded = [];

    protected $casts = ['revision_date' => 'date'];

    public function plan() { return $this->belongsTo(BudgetPlan::class, 'budget_plan_id'); }

    public function details() { return $this->hasMany(BudgetRevisionDetail::class); }

    public function approvals() { return $this->morphMany(Approval::class, 'approvable'); }
}
