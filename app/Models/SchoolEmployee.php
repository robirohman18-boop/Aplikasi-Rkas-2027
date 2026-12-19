<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SchoolEmployee extends Model
{
    use BelongsToSchool, SoftDeletes;

    protected $guarded = [];

    protected $casts = ['is_active' => 'boolean'];
}
