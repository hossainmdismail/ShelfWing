<?php

namespace App\Providers\Filament;

use App\Filament\Widgets\QuickLinks;
use App\Http\Controllers\ProductGuideController;
use Filament\Actions\Action;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Width;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class BuyerPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('buyer')
            ->path('buyer')
            ->login()
            ->brandName('Buyer Portal')
            ->renderHook(PanelsRenderHook::STYLES_AFTER, fn () => new HtmlString('<link rel="stylesheet" href="'.e(asset('assets/css/buyer-profile.css?v=5')).'">'))
            ->databaseTransactions()
            ->sidebarCollapsibleOnDesktop()
            ->maxContentWidth(Width::Full)
            ->userMenuItems([
                Action::make('lookup')->label('Member history')->url(fn () => route('member.index'))->openUrlInNewTab(),
                Action::make('apply')->label('Buyer application')->url(fn () => route('buyer.apply'))->openUrlInNewTab(),
                Action::make('website')->label('Website admin')->url(fn () => url('/admin')),
            ])
            ->colors([
                'primary' => Color::Teal,
            ])
            ->discoverResources(in: app_path('Filament/Buyer/Resources'), for: 'App\Filament\Buyer\Resources')
            ->discoverPages(in: app_path('Filament/Buyer/Pages'), for: 'App\Filament\Buyer\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->widgets([QuickLinks::class])
            ->discoverWidgets(in: app_path('Filament/Buyer/Widgets'), for: 'App\Filament\Buyer\Widgets')
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authenticatedRoutes(function () {
                Route::get('products/{product}/guide', ProductGuideController::class)->name('product-guide');
            })
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
