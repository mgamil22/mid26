<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('view-users', fn ($user) => in_array($user->role, ['admin', 'librarian'], true));
        Gate::define('manage-books', fn ($user) => in_array($user->role, ['admin', 'librarian'], true));
        Gate::define('create-librarian', fn ($user) => $user->role === 'admin');
        Gate::define('view-roles', fn ($user) => in_array($user->role, ['admin', 'librarian'], true));
        Gate::define('borrow-books', fn ($user) => $user->role === 'member');
    }
}
