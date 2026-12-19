<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class School extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    public function profile() { return $this->hasOne(SchoolProfile::class); }

    public function users() { return $this->hasMany(User::class); }

    public function fiscalYears() { return $this->hasMany(FiscalYear::class); }

    public function activeFiscalYear()
    {
        return $this->hasOne(FiscalYear::class)->where('is_active', true);
    }
}
