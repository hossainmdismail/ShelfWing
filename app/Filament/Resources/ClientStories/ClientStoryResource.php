<?php

namespace App\Filament\Resources\ClientStories;

use App\Filament\ContentResource;
use App\Filament\Resources\ClientStories\Pages\CreateClientStory;
use App\Filament\Resources\ClientStories\Pages\EditClientStory;
use App\Filament\Resources\ClientStories\Pages\ListClientStories;
use App\Models\ClientStory;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;

class ClientStoryResource extends ContentResource
{
    protected static ?string $model = ClientStory::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $navigationLabel = 'Client Stories';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    protected static function fields(): array
    {
        return [
            TextInput::make('name')->label('Client name')->required()->maxLength(150),
            TextInput::make('subtitle')->placeholder('Founder · Client since 2025')->maxLength(180),
            TextInput::make('result')->label('Result badge')->maxLength(80),
            TextInput::make('alt')->label('Portrait alt text')->maxLength(255),
            static::image('portrait')->required()->helperText('Vertical portrait, ideally 900 × 1200.'),
            Textarea::make('quote')->required()->rows(5)->maxLength(1000),
            TextInput::make('video_url')->label('YouTube URL')->url()->regex(ClientStory::VIDEO_PATTERN)->maxLength(1000)->live(onBlur: true),
            TextInput::make('duration')->placeholder('2:14')->regex('/^\d{1,3}:[0-5]\d$/')->visible(fn (Get $get) => filled($get('video_url'))),
        ];
    }

    protected static function columns(): array
    {
        return [
            ImageColumn::make('portrait')->disk('public')->visibility('public')->circular(),
            TextColumn::make('name')->searchable()->sortable(),
            TextColumn::make('result')->searchable()->limit(40),
            TextColumn::make('quote')->searchable()->limit(45),
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListClientStories::route('/'),
            'create' => CreateClientStory::route('/create'),
            'edit' => EditClientStory::route('/{record}/edit'),
        ];
    }
}
