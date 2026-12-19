<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoginHistory extends Model
{
    public $timestamps = false;

    protected $fillable = ['user_id', 'username', 'success', 'ip_address', 'user_agent', 'created_at'];

    protected $casts = ['success' => 'boolean', 'created_at' => 'datetime'];

    public function user() { return $this->belongsTo(User::class); }
}
