<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

/**
 * Records which user created and last changed a row.
 *
 * Seeders and console commands run without a session, so both columns are
 * nullable and simply stay empty in that case.
 */
trait StampsAuthor
{
    public static function bootStampsAuthor(): void
    {
        static::creating(function (Model $model): void {
            $model->created_id = Auth::id();
        });

        static::updating(function (Model $model): void {
            $model->updated_id = Auth::id();
        });
    }
}
