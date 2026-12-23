<?php

namespace App\Filament\Resources\PartnerLogos;

use App\Filament\ContentResource;
use App\Filament\Resources\PartnerLogos\Pages\CreatePartnerLogo;
use App\Filament\Resources\PartnerLogos\Pages\EditPartnerLogo;
use App\Filament\Resources\PartnerLogos\Pages\ListPartnerLogos;
use App\Models\PartnerLogo;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;

class PartnerLogoResource extends ContentResource
{
    protected static ?string $model = PartnerLogo::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $navigationLabel = 'Partner Logos';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-photo';

    protected static function fields(): array
    {
        return [
            TextInput::make('name')->label('Partner name')->required()->maxLength(150),
            Select::make('placement')->options(PartnerLogo::PLACEMENTS)->required()->default('partners'),
            Select::make('style')->label('Logo design')->options(PartnerLogo::STYLES)->live()->required()->default('upload'),
            TextInput::make('website')->url()->rule('url:http,https')->maxLength(1024),
            static::image('image')->label('Logo image')->visible(fn (Get $get) => $get('style') === 'upload')->required(),
            TextInput::make('alt')->label('Alternative text')->maxLength(255),
        ];
    }

    protected static function columns(): array
    {
        return [
            ImageColumn::make('image')->disk('public')->visibility('public'),
            TextColumn::make('name')->searchable()->sortable(),
            TextColumn::make('placement')->formatStateUsing(fn ($state) => PartnerLogo::PLACEMENTS[$state]),
            TextColumn::make('style')->formatStateUsing(fn ($state) => PartnerLogo::STYLES[$state]),
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPartnerLogos::route('/'),
            'create' => CreatePartnerLogo::route('/create'),
            'edit' => EditPartnerLogo::route('/{record}/edit'),
        ];
    }
}
