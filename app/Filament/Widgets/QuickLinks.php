<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class QuickLinks extends Widget
{
    protected static ?int $sort = 0;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.widgets.quick-links';

    public static function canView(): bool
    {
        return (bool) auth()->user()?->is_admin;
    }

    protected function getViewData(): array
    {
        return ['links' => [
            ['Member check', route('member.index'), 'heroicon-o-identification'],
            ['Buyer application', route('buyer.apply'), 'heroicon-o-user-plus'],
            ['Website', route('home'), 'heroicon-o-globe-alt'],
            ['Contact', route('contact'), 'heroicon-o-envelope'],
        ]];
    }
}
