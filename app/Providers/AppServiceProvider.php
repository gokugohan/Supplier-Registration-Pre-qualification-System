<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Gate::define('manage-tenders', fn(User $user) =>
            in_array($user->role, ['super_admin', 'procurement_officer'])
        );

        Gate::define('evaluate', fn(User $user) =>
            in_array($user->role, ['super_admin', 'evaluator'])
        );

        Gate::define('approve-applications', fn(User $user) =>
            $user->role === 'super_admin'
        );
    }
}
