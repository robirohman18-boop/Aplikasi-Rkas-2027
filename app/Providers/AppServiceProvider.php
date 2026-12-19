<?php

namespace App\Providers;

use App\Models\Permission;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        if (getenv('CODESPACES')) {
            URL::forceScheme('https'); // Codespaces menyajikan lewat HTTPS proxy
        }

        // Setiap permission menjadi Gate: @can('budget.manage'), middleware 'can:budget.manage'
        if (Schema::hasTable('permissions')) {
            foreach (Permission::pluck('slug') as $slug) {
                Gate::define($slug, fn ($user) => $user->is_active && $user->hasPermission($slug));
            }
        }
    }
}
