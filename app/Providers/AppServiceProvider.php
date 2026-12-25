<?php

namespace App\Providers;

use App\Filament\Commands\MakeAdminUserCommand;
use App\Models\Buyer\Activity;
use App\Models\Buyer\PaymentMethod;
use App\Models\Buyer\PortalRecord;
use App\Models\Content;
use App\Policies\BuyerPolicy;
use App\Policies\ContentPolicy;
use App\Policies\PaymentMethodPolicy;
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
        Gate::policy(PortalRecord::class, BuyerPolicy::class);
        Gate::policy(Activity::class, BuyerPolicy::class);
        Gate::policy(PaymentMethod::class, PaymentMethodPolicy::class);
    }
}
