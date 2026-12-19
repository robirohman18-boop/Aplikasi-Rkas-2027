<?php

namespace App\Models\Concerns;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

/** Mencatat created / updated / deleted ke tabel audit_logs. */
trait Auditable
{
    public static function bootAuditable(): void
    {
        foreach (['created', 'updated', 'deleted'] as $event) {
            static::$event(function ($model) use ($event) {
                $hidden = ['updated_at', 'created_at', 'password', 'remember_token'];
                $new = collect($model->getAttributes())->except($hidden)->all();
                $old = collect($model->getOriginal())->except($hidden)->all();

                if ($event === 'updated') {
                    $changed = array_keys($model->getChanges());
                    $new = collect($new)->only($changed)->except($hidden)->all();
                    $old = collect($old)->only($changed)->all();
                    if (! $new) {
                        return;
                    }
                }

                AuditLog::create([
                    'school_id' => $model->school_id ?? Auth::user()?->school_id,
                    'user_id' => Auth::id(),
                    'event' => $event,
                    'auditable_type' => $model::class,
                    'auditable_id' => $model->getKey(),
                    'old_values' => $event === 'created' ? null : $old,
                    'new_values' => $event === 'deleted' ? null : $new,
                    'ip_address' => request()?->ip(),
                    'user_agent' => request()?->userAgent(),
                ]);
            });
        }
    }
}
