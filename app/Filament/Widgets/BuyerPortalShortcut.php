<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class BuyerPortalShortcut extends Widget
{
    protected static ?int $sort = -2;

    protected static bool $isLazy = false;

    protected string $view = 'filament.widgets.buyer-portal-shortcut';

    public static function canView(): bool
    {
        return (bool) auth()->user()?->canAccessPanel(filament()->getPanel('buyer'));
    }
}
