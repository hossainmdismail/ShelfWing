<?php

use App\Providers\AppServiceProvider;
use App\Providers\Filament\AdminPanelProvider;
use App\Providers\Filament\BuyerPanelProvider;

return [
    AppServiceProvider::class,
    AdminPanelProvider::class,
    BuyerPanelProvider::class,
];
