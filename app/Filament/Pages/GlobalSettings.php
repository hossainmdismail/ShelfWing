<?php

namespace App\Filament\Pages;

use App\Filament\SettingsPage;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;

class GlobalSettings extends SettingsPage
{
    protected const GROUP = 'general';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected function fields(): array
    {
        $socials = [];
        foreach (['facebook', 'linkedin', 'instagram', 'youtube', 'twitter'] as $network) {
            $socials[] = TextInput::make($network)->url()->rule('url:http,https')->maxLength(500);
        }

        return [
            Section::make('Brand')->columns(2)->schema([
                TextInput::make('site_name')->required()->maxLength(120),
                TextInput::make('tagline')->maxLength(200),
                $this->image('logo'), $this->image('favicon'),
            ]),
            Section::make('Contact & footer')->columns(2)->schema([
                TextInput::make('email')->email()->maxLength(254),
                TextInput::make('phone')->tel()->maxLength(40)->helperText('Include country code for international numbers.'),
                TextInput::make('whatsapp')->label('WhatsApp number')->regex('/^\+?[0-9]{7,15}$/'),
                TextInput::make('map_url')->label('Map URL')->url()->rule('url:http,https')->maxLength(1000),
                Textarea::make('address')->maxLength(500),
                Textarea::make('footer_text')->maxLength(500),
                TextInput::make('copyright')->placeholder('Automatic year and site name')->maxLength(250)->columnSpanFull(),
            ]),
            Section::make('Partners & client stories')->collapsed()->columns(2)->schema([
                TextInput::make('partner_count')->required()->maxLength(20),
                TextInput::make('client_count')->maxLength(20),
                TextInput::make('stories_heading')->required()->maxLength(80),
                TextInput::make('stories_accent')->required()->maxLength(80),
                TextInput::make('rating')->numeric()->minValue(1)->maxValue(5)->step(0.1)->helperText('Leave empty to hide the rating row.'),
                TextInput::make('reviews')->maxLength(80),
            ]),
            Section::make('Journal & free guide')->collapsed()->columns(2)->schema([
                TextInput::make('journal_heading')->required()->maxLength(80),
                TextInput::make('journal_accent')->required()->maxLength(80),
                TextInput::make('guide_title')->required()->maxLength(120),
                TextInput::make('guide_cover')->required()->maxLength(80),
                TextInput::make('guide_edition')->required()->maxLength(50),
                TextInput::make('guide_info')->required()->maxLength(80),
                TextInput::make('guide_url')->url()->rule('url:http,https')->maxLength(1000)->helperText('Link to a PDF or download page. Defaults to the contact section.'),
            ]),
            Section::make('Social links')->columns(2)->schema($socials),
        ];
    }
}
