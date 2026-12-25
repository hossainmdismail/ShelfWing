<?php

namespace App\Filament\Buyer\Widgets;

use App\Models\Buyer\Tier;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class TierBreakdown extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table->query(Tier::withDistribution())
            ->heading('Distribution by tier')
            ->description('Member counts reflect current tiers. Each delivery keeps the tier and unit values recorded when assigned.')
            ->defaultSort('level')->paginated(false)
            ->headerActions([
                Action::make('application')->label('Application form')->url(fn () => route('buyer.apply'))->openUrlInNewTab()->outlined(),
                Action::make('inventory')->label('Product assignments')->url(fn () => route('filament.buyer.resources.assignments.index')),
            ])
            ->columns([
                TextColumn::make('name')->label('Tier')->badge()->description(fn (Tier $record) => $record->description),
                TextColumn::make('members_count')->label('Members')->numeric(),
                TextColumn::make('units')->label('Delivered units')->numeric(),
                TextColumn::make('total_cents')->label('Retail value')->money('USD', divideBy: 100),
                TextColumn::make('actual_cents')->label('Actual cost')->money('USD', divideBy: 100),
            ]);
    }
}
