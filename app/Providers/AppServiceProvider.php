<?php

namespace App\Providers;

use App\Filament\Commands\MakeAdminUserCommand;
use App\Models\Content;
use App\Policies\ContentPolicy;
use Filament\Commands\MakeUserCommand;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(MakeUserCommand::class, MakeAdminUserCommand::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Content::class, ContentPolicy::class);
    }
}
