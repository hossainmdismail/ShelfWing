<?php

namespace App\Filament\Resources\ContactSubmissions;

use App\Filament\Resources\ContactSubmissions\Pages\ManageContactSubmissions;
use App\Models\ContactSubmission;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ContactSubmissionResource extends Resource
{
    protected static ?string $model = ContactSubmission::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-inbox';

    protected static ?string $pluralModelLabel = 'Contact Inbox';

    protected static ?string $recordTitleAttribute = 'name';

    public static function canViewAny(): bool
    {
        return (bool) auth()->user()?->is_admin;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('name'),
            TextEntry::make('email')->copyable(),
            TextEntry::make('phone')->placeholder('Not supplied'),
            TextEntry::make('interest'),
            TextEntry::make('listing')->label('Amazon listing or ASIN')->placeholder('Not supplied')->columnSpanFull(),
            TextEntry::make('message')->placeholder('No message')->columnSpanFull(),
            TextEntry::make('consented_at')->dateTime()->label('Consent given'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('created_at', 'desc')->columns([
            IconColumn::make('is_read')->label('Read')->boolean(),
            TextColumn::make('created_at')->label('Received')->dateTime()->sortable(),
            TextColumn::make('name')->searchable(),
            TextColumn::make('email')->searchable()->copyable(),
            TextColumn::make('interest')->searchable()->badge(),
            TextColumn::make('message')->limit(45)->searchable()->wrap(),
        ])->filters([TernaryFilter::make('is_read')->label('Read')])->recordActions([
            ViewAction::make(),
            Action::make('toggleRead')
                ->label(fn (ContactSubmission $record) => $record->is_read ? 'Mark unread' : 'Mark read')
                ->visible(fn () => static::canViewAny())
                ->action(function (ContactSubmission $record) {
                    abort_unless(static::canViewAny(), 403);
                    $record->is_read = ! $record->is_read;
                    $record->save();
                }),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageContactSubmissions::route('/')];
    }
}
