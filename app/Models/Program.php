<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Program extends Model
{
    use BelongsToSchool, SoftDeletes;

    protected $guarded = [];

    public function activities() { return $this->hasMany(Activity::class); }

}
