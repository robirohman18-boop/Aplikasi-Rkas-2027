<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FundingSource extends Model
{
    use BelongsToSchool, SoftDeletes;

    protected $guarded = [];

    protected $casts = ["is_active" => "boolean"];

    public function budgetDetails() { return $this->hasMany(BudgetDetail::class); }

}
