<?php

namespace App\Filament\Pages;

use App\Filament\SettingsPage;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;

class SeoSettings extends SettingsPage
{
    protected const GROUP = 'seo';

    protected static ?string $title = 'SEO Settings';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-magnifying-glass';

    protected function fields(): array
    {
        $robots = ['index,follow', 'noindex,follow', 'index,nofollow', 'noindex,nofollow'];

        return [
            Section::make('Global defaults')->columns(2)->schema([
                TextInput::make('title')->label('Meta title')->placeholder('Site name | Tagline')->maxLength(200),
                Select::make('robots')->options(array_combine($robots, $robots))->required(),
                Textarea::make('description')->label('Meta description')->maxLength(500)->columnSpanFull(),
                TextInput::make('canonical_base')->label('Canonical base URL')->url()->rule('url:http,https')->regex('~^https?://[^?#]+$~i')->maxLength(500)->placeholder(config('app.url')),
                TextInput::make('google_verification')->label('Google Search Console verification token')->maxLength(255),
                TextInput::make('social_title')->maxLength(200),
                Textarea::make('social_description')->maxLength(500),
                $this->image('social_image')->label('Open Graph and X image'),
            ]),
            Section::make('Homepage')->description('Leave fields blank to inherit global defaults.')->columns(2)->schema([
                TextInput::make('home_title')->label('Meta title')->maxLength(200),
                Select::make('home_robots')->label('Robots')->options(array_combine($robots, $robots)),
                Textarea::make('home_description')->label('Meta description')->maxLength(500),
                $this->image('home_image')->label('Social image'),
            ]),
            Section::make('About page')->columns(2)->schema([
                TextInput::make('about_title')->label('Meta title')->maxLength(200),
                Select::make('about_robots')->label('Robots')->options(array_combine($robots, $robots)),
                Textarea::make('about_description')->label('Meta description')->maxLength(500),
                $this->image('about_image')->label('Social image'),
            ]),
            Section::make('Contact page')->columns(2)->schema([
                TextInput::make('contact_title')->label('Meta title')->maxLength(200),
                Select::make('contact_robots')->label('Robots')->options(array_combine($robots, $robots)),
                Textarea::make('contact_description')->label('Meta description')->maxLength(500),
                $this->image('contact_image')->label('Social image'),
            ]),
        ];
    }
}
