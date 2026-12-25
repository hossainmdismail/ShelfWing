<?php

namespace App\Filament\Buyer\Widgets;

use App\Models\Buyer\Assignment;
use App\Models\Buyer\Lead;
use App\Models\Buyer\Member;
use App\Models\Buyer\Product;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DistributionOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $heading = 'Distribution overview';

    protected ?string $description = 'Amounts in USD. Retail value measures products delivered. Sales revenue and cash payments are outside this report.';

    protected ?string $pollingInterval = null;

    protected function getStats(): array
    {
        $totals = Assignment::delivered()->selectRaw('SUM(quantity) AS units, SUM(quantity*retail_cents) AS retail, SUM(quantity*cost_cents) AS cost')->first();

        return [
            Stat::make('New applications', Lead::where('status', 'New')->count())->description('Review buyer leads')->color('info')->url(url('/buyer/leads')),
            Stat::make('Active members', Member::where('status', 'Active')->count())->description('Open buyer profiles')->color('success')->url(url('/buyer/members')),
            Stat::make('Available units', Product::where('status', 'Active')->sum('available'))->description('Active inventory')->url(url('/buyer/products')),
            Stat::make('Products distributed', (int) $totals->units)->description('Delivered units')->url(url('/buyer/assignments')),
            Stat::make('Delivered retail', '$'.number_format($totals->retail / 100, 2))->description('View breakdown by tier')->color('success')->url(url('/buyer/tiers')),
            Stat::make('Actual product cost', '$'.number_format($totals->cost / 100, 2))->description('At assignment, delivered units only'),
        ];
    }
}
