<?php

namespace App\Filament\Buyer;

use App\Models\Buyer\Member;
use App\Models\Buyer\Tier;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;

abstract class PortalResource extends Resource
{
    protected static string|\UnitEnum|null $navigationGroup = 'Buyers';

    protected static bool $isGloballySearchable = false;

    protected static function fields(): array
    {
        return [];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components(static::fields());
    }

    protected static function contacts(): array
    {
        return [
            TextInput::make('name')->required()->maxLength(150),
            TextInput::make('email')->email()->required()->maxLength(254)->dehydrateStateUsing(fn (string $state) => strtolower(trim($state)))->when(static::getModel() === Member::class, fn (TextInput $field) => $field->unique(ignoreRecord: true)),
            TextInput::make('phone')->tel()->required()->maxLength(40),
            TextInput::make('whatsapp')->label('WhatsApp')->tel()->maxLength(40),
            TextInput::make('location')->required()->maxLength(255),
            Textarea::make('address')->label('Delivery address')->maxLength(1500),
            Textarea::make('notes')->label('Admin notes')->rows(3)->maxLength(5000)->columnSpanFull(),
        ];
    }

    protected static function choices(array $values): array
    {
        return array_combine($values, $values);
    }

    protected static function tier(): Select
    {
        return Select::make('tier_id')->label('Tier')->required()->options(fn () => Tier::orderBy('level')->pluck('name', 'id'));
    }

    protected static function member(bool $active = false): Select
    {
        $options = fn () => Member::query()->when($active, fn ($q) => $q->where('status', 'Active'));

        return Select::make('member_id')->label('Member')->required()->searchable()
            ->getSearchResultsUsing(fn (string $search) => $options()->where(fn ($q) => $q->whereLike('name', "%$search%")->orWhereLike('member_code', "%$search%")->orWhereLike('email', "%$search%"))->limit(40)->get()->mapWithKeys(fn (Member $member) => [$member->id => $member->name.' · '.$member->member_code]))
            ->getOptionLabelUsing(fn ($value) => Member::find($value)?->name)->exists(Member::class, 'id');
    }

    protected static function money(string $field, string $label): TextInput
    {
        return TextInput::make($field)->label($label)->prefix('$')->required()->numeric()->minValue(0)->maxValue(9999999)->step('0.01')->rule('decimal:0,2')
            ->formatStateUsing(fn ($state) => $state === null ? null : number_format($state / 100, 2, '.', ''))
            ->dehydrateStateUsing(fn ($state) => (int) round($state * 100));
    }

    protected static function usd(string $field, string $label): TextColumn
    {
        return TextColumn::make($field)->label($label)->money('USD', divideBy: 100)->sortable();
    }
}
