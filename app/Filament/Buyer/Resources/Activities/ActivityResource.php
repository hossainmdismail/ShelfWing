<?php

namespace App\Filament\Buyer\Resources\Activities;

use App\Filament\Buyer\PortalResource;
use App\Filament\Buyer\Resources\Activities\Pages\ManageActivities;
use App\Models\Buyer\Activity;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ActivityResource extends PortalResource
{
    protected static ?string $model = Activity::class;

    protected static ?string $recordTitleAttribute = 'event';

    protected static ?string $pluralModelLabel = 'Activity History';

    protected static ?int $navigationSort = 2;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clock';

    protected static string|\UnitEnum|null $navigationGroup = 'Administration';

    public static function table(Table $table): Table
    {
        return $table->defaultSort('id', 'desc')->columns([
            TextColumn::make('created_at')->dateTime()->sortable(),
            TextColumn::make('actor.name')->placeholder('Application / system'),
            TextColumn::make('entity')->badge(),
            TextColumn::make('record_id')->label('Record'),
            TextColumn::make('member.name')->searchable()->placeholder('—'),
            TextColumn::make('event')->searchable(),
            TextColumn::make('details')->state(fn (Activity $record) => $record->summary())->wrap(),
        ])->filters([
            SelectFilter::make('entity')->options(fn () => Activity::distinct()->pluck('entity', 'entity')),
            SelectFilter::make('event')->options(fn () => Activity::distinct()->pluck('event', 'event')),
            SelectFilter::make('member')->relationship('member', 'name')->searchable(),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageActivities::route('/')];
    }
}
