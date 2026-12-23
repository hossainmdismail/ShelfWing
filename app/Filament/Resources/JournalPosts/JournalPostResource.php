<?php

namespace App\Filament\Resources\JournalPosts;

use App\Filament\ContentResource;
use App\Filament\Resources\JournalPosts\Pages\CreateJournalPost;
use App\Filament\Resources\JournalPosts\Pages\EditJournalPost;
use App\Filament\Resources\JournalPosts\Pages\ListJournalPosts;
use App\Models\JournalPost;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Str;

class JournalPostResource extends ContentResource
{
    protected static ?string $model = JournalPost::class;

    protected static ?string $recordTitleAttribute = 'title';

    protected static ?string $navigationLabel = 'Journal';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-newspaper';

    protected static function fields(): array
    {
        return [
            TextInput::make('title')->required()->maxLength(200)->live(onBlur: true)
                ->afterStateUpdated(function (?string $state, ?string $old, Get $get, Set $set, string $operation) {
                    if ($operation === 'create' && (blank($get('slug')) || $get('slug') === Str::slug($old ?? ''))) {
                        $set('slug', Str::limit(Str::slug($state ?? ''), 180, ''));
                    }
                }),
            TextInput::make('slug')->required()->maxLength(180)->unique(ignoreRecord: true)->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')->prefix('/journal/'),
            TextInput::make('category')->required()->maxLength(100),
            TextInput::make('minutes')->label('Reading time in minutes')->integer()->minValue(1)->maxValue(999)->placeholder('Calculated automatically'),
            DateTimePicker::make('published_at')->label('Publish at (UTC)')->seconds(false)->required()->default(now()),
            Toggle::make('featured')->label('Featured')->inline(false)->helperText('Prioritize on the homepage and in the journal.'),
            Textarea::make('excerpt')->rows(3)->maxLength(600)->columnSpanFull(),
            RichEditor::make('body')->required()->toolbarButtons([['bold', 'italic', 'underline', 'link'], ['h2', 'h3', 'blockquote', 'bulletList', 'orderedList'], ['undo', 'redo']])->columnSpanFull(),
            static::image('cover')->required(),
            TextInput::make('alt')->label('Cover alt text')->maxLength(255),
            TextInput::make('author')->required()->maxLength(120),
            TextInput::make('role')->label('Author role')->maxLength(150),
            static::image('avatar')->label('Author photo'),
            Section::make('SEO overrides')->collapsed()->columnSpanFull()->schema([
                TextInput::make('meta_title')->maxLength(200),
                Textarea::make('meta_description')->maxLength(500),
                static::image('social_image'),
            ]),
        ];
    }

    protected static function columns(): array
    {
        return [
            ImageColumn::make('cover')->disk('public')->visibility('public'),
            TextColumn::make('title')->searchable()->wrap()->sortable(),
            TextColumn::make('category')->badge()->searchable(),
            TextColumn::make('author')->searchable()->toggleable(),
            TextColumn::make('published_at')->dateTime()->sortable(),
            IconColumn::make('featured')->boolean(),
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListJournalPosts::route('/'),
            'create' => CreateJournalPost::route('/create'),
            'edit' => EditJournalPost::route('/{record}/edit'),
        ];
    }
}
