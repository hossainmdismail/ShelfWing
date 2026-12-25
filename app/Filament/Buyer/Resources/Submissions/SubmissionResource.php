<?php

namespace App\Filament\Buyer\Resources\Submissions;

use App\Filament\Buyer\PortalResource;
use App\Filament\Buyer\Resources\Submissions\Pages\ManageSubmissions;
use App\Models\Buyer\Submission;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SubmissionResource extends PortalResource
{
    protected static ?string $model = Submission::class;

    protected static ?string $recordTitleAttribute = 'type';

    protected static ?string $pluralModelLabel = 'Feedback & Submissions';

    protected static ?int $navigationSort = 3;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    protected static string|\UnitEnum|null $navigationGroup = 'Distribution';

    public static function table(Table $table): Table
    {
        return $table->description('Record voluntary feedback from a delivered product in Product Assignments. No Amazon reviews required.')
            ->defaultSort('id', 'desc')->columns([
                TextColumn::make('created_at')->dateTime()->sortable(),
                TextColumn::make('assignment.member.name')->label('Member')->searchable(),
                TextColumn::make('assignment.product_name')->label('Product')->searchable(),
                TextColumn::make('type')->badge(),
                TextColumn::make('body')->label('Submission')->wrap()->searchable(),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageSubmissions::route('/')];
    }
}
