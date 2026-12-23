<?php

namespace App\Filament;

use App\Models\JournalPost;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ReplicateAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

abstract class ContentResource extends Resource
{
    protected static string|\UnitEnum|null $navigationGroup = 'Website content';

    abstract protected static function fields(): array;

    abstract protected static function columns(): array;

    protected static function image(string $field): FileUpload
    {
        return FileUpload::make($field)->image()->disk('public')->visibility('public')
            ->directory(static::getSlug())->preventFilePathTampering()
            ->acceptedFileTypes(['image/png', 'image/webp', 'image/jpeg', 'image/avif'])->maxSize(5120);
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(static::getModelLabel())->schema(static::fields())->columns(2)->columnSpanFull(),
            Section::make('Visibility')->columns(2)->columnSpanFull()->schema([
                TextInput::make('sort_order')->integer()->required()->minValue(0)->maxValue(2147483647)
                    ->default(fn () => static::getModel()::max('sort_order') + 1),
                Toggle::make('is_active')->label('Active')->default(false)->inline(false),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('sort_order')->reorderable('sort_order')
            ->columns([
                TextColumn::make('sort_order')->label('Order')->sortable(),
                ...static::columns(),
                ToggleColumn::make('is_active')->label('Active'),
            ])
            ->filters([TernaryFilter::make('is_active')->label('Active')])
            ->recordActions([
                ViewAction::make()->schema(fn (Schema $schema) => static::form($schema)),
                EditAction::make(),
                ReplicateAction::make()->excludeAttributes(['template_key'])->requiresConfirmation()
                    ->beforeReplicaSaved(function (ReplicateAction $action) {
                        $copy = $action->getReplica();
                        $copy->is_active = false;
                        $copy->sort_order = $copy::max('sort_order') + 1;
                        if ($copy instanceof JournalPost) {
                            $stem = Str::limit($copy->slug, 160, '');
                            $n = 1;
                            do {
                                $copy->slug = $stem.'-copy-'.$n++;
                            } while (JournalPost::where('slug', $copy->slug)->exists());
                            $copy->featured = false;
                        }
                    }),
                DeleteAction::make(),
            ])->toolbarActions([DeleteBulkAction::make()]);
    }
}
