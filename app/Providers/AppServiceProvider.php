<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Permission names live in the database, so a single check answers for
        // all of them instead of declaring one Gate per name.
        Gate::before(function (User $user, string $permissionName) {
            return $user->hasPermission($permissionName) ? true : null;
        });
    }
}
