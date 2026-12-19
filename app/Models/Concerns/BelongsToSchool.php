<?php

namespace App\Models\Concerns;

use App\Models\School;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

/**
 * Isolasi data per sekolah: semua query otomatis dibatasi ke school_id user login.
 * Administrator tanpa sekolah (school_id null) dapat melihat semua data.
 */
trait BelongsToSchool
{
    public static function bootBelongsToSchool(): void
    {
        static::addGlobalScope('school', function (Builder $query) {
            $user = Auth::user();
            if ($user && $user->school_id) {
                $query->where($query->getModel()->getTable() . '.school_id', $user->school_id);
            }
        });

        static::creating(function ($model) {
            if (empty($model->school_id) && Auth::user()?->school_id) {
                $model->school_id = Auth::user()->school_id;
            }
        });
    }

    public function school()
    {
        return $this->belongsTo(School::class);
    }
}
