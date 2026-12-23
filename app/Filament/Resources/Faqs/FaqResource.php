<?php

namespace App\Filament\Resources\Faqs;

use App\Filament\ContentResource;
use App\Filament\Resources\Faqs\Pages\CreateFaq;
use App\Filament\Resources\Faqs\Pages\EditFaq;
use App\Filament\Resources\Faqs\Pages\ListFaqs;
use App\Models\Faq;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;

class FaqResource extends ContentResource
{
    protected static ?string $model = Faq::class;

    protected static ?string $recordTitleAttribute = 'question';

    protected static ?string $navigationLabel = 'FAQs';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-question-mark-circle';

    protected static function fields(): array
    {
        return [
            TextInput::make('question')->required()->maxLength(255)->columnSpanFull(),
            Textarea::make('answer')->required()->rows(6)->maxLength(5000)->columnSpanFull(),
        ];
    }

    protected static function columns(): array
    {
        return [
            TextColumn::make('question')->searchable()->wrap(),
            TextColumn::make('answer')->limit(75)->searchable()->wrap(),
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFaqs::route('/'),
            'create' => CreateFaq::route('/create'),
            'edit' => EditFaq::route('/{record}/edit'),
        ];
    }
}
