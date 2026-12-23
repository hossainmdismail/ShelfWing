<?php

namespace App\Filament;

use App\Models\GlobalSetting;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;

abstract class SettingsPage extends Page
{
    protected string $view = 'filament.pages.settings';

    protected static string|\UnitEnum|null $navigationGroup = 'Settings';

    public array $data = [];

    abstract protected function fields(): array;

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->is_admin;
    }

    public function mount(): void
    {
        $values = GlobalSetting::current()->getAttribute(static::GROUP);
        $this->form->fill(static::GROUP === 'general' ? $values + GlobalSetting::HOME_DEFAULTS : $values);
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components($this->fields())->statePath('data');
    }

    protected function image(string $name): FileUpload
    {
        return FileUpload::make($name)->image()->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp'])
            ->disk('public')->visibility('public')->directory('settings')->maxSize(4096);
    }

    public function save(): void
    {
        abort_unless(static::canAccess(), 403);
        GlobalSetting::current()->update([static::GROUP => $this->form->getState()]);
        Notification::make()->title('Settings saved')->success()->send();
    }
}
