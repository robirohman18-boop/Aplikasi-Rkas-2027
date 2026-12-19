<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BudgetRevisionDetail extends Model
{
    protected $guarded = [];

    protected $casts = ['snapshot' => 'array'];

    public function revision() { return $this->belongsTo(BudgetRevision::class, 'budget_revision_id'); }

    public function budgetDetail() { return $this->belongsTo(BudgetDetail::class); }
}
