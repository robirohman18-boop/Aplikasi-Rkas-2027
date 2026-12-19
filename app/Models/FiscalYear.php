<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class FiscalYear extends Model
{
    use BelongsToSchool;

    protected $guarded = [];

    protected $casts = ['start_date' => 'date', 'end_date' => 'date', 'is_active' => 'boolean'];

    public function budgetPlans() { return $this->hasMany(BudgetPlan::class); }

    public function transactions() { return $this->hasMany(Transaction::class); }
}
