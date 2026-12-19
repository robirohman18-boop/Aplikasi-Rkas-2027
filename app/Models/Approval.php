<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class Approval extends Model
{
    use BelongsToSchool;

    protected $guarded = [];

    public function approvable() { return $this->morphTo(); }

    public function user() { return $this->belongsTo(User::class); }
}
