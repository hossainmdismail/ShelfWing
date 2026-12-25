<?php

namespace App\Filament\Buyer\Resources\Tiers;

use App\Filament\Buyer\PortalResource;
use App\Filament\Buyer\Resources\Tiers\Pages\ManageTiers;
use App\Models\Buyer\Tier;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class TierResource extends PortalResource
{
    protected static ?string $model = Tier::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $pluralModelLabel = 'Tiers';

    protected static ?int $navigationSort = 3;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-squares-2x2';

    protected static string|\UnitEnum|null $navigationGroup = 'Buyers';

    protected static function fields(): array
    {
        return [TextInput::make('description')->required()->maxLength(255)];
    }

    public static function table(Table $table): Table
    {
        return $table->description('Change a member’s tier in Final Members. Delivered products remain attributed to their original assignment tier.')
            ->modifyQueryUsing(fn (Builder $query) => $query->withDistribution())->defaultSort('level')->columns([
                TextColumn::make('level')->label('Tier')->badge(),
                TextColumn::make('name'),
                TextColumn::make('description'),
                TextColumn::make('members_count')->label('Current members'),
                TextColumn::make('units')->label('Delivered units'),
                static::usd('total_cents', 'Delivered retail'),
            ])->recordActions([EditAction::make()->label('Edit description')]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageTiers::route('/')];
    }
}
