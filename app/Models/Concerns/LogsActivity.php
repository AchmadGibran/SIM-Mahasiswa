<?php

namespace App\Models\Concerns;

use App\Models\ActivityLog;

trait LogsActivity
{
    public static function bootLogsActivity(): void
    {
        foreach (['created', 'updated', 'deleted'] as $event) {
            static::$event(function ($model) use ($event) {
                if (app()->runningInConsole()) {
                    return; // seeder/artisan tidak dicatat
                }

                $changes = null;
                if ($event === 'updated') {
                    $changes = collect($model->getChanges())
                        ->except('updated_at')
                        ->map(fn ($new, $key) => ['dari' => $model->getOriginal($key), 'ke' => $new])
                        ->all();
                    if (empty($changes)) {
                        return;
                    }
                }

                ActivityLog::create([
                    'user_id'       => auth()->id(),
                    'action'        => $event,
                    'subject_type'  => static::class,
                    'subject_id'    => $model->getKey(),
                    'subject_label' => $model->nama ?? $model->nama_prodi ?? ('#'.$model->getKey()),
                    'changes'       => $changes,
                    'ip_address'    => request()->ip(),
                ]);
            });
        }
    }
}
