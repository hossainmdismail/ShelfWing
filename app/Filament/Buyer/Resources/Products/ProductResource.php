<?php

namespace App\Filament\Buyer\Resources\Products;

use App\Filament\Buyer\PortalResource;
use App\Filament\Buyer\Resources\Products\Pages\ManageProducts;
use App\Models\Buyer\Product;
use App\Support\BuyerWorkflow;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ProductResource extends PortalResource
{
    protected static ?string $model = Product::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $pluralModelLabel = 'Products';

    protected static ?int $navigationSort = 1;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cube';

    protected static string|\UnitEnum|null $navigationGroup = 'Distribution';

    private static function uploadLimit(int $maxMb): float
    {
        $limit = ini_parse_quantity(ini_get('upload_max_filesize'));

        return $limit > 0 ? min($maxMb, $limit / 1048576) : $maxMb;
    }

    protected static function fields(): array
    {
        return [
            TextInput::make('name')->required()->maxLength(255),
            TextInput::make('brand')->required()->maxLength(255),
            TextInput::make('category')->required()->maxLength(255),
            TextInput::make('asin')->label('ASIN (optional)')->nullable()->regex('/^[A-Za-z0-9]{10}$/')->dehydrateStateUsing(fn (?string $state) => filled($state) ? strtoupper($state) : null),
            TextInput::make('sku')->label('SKU')->required()->unique(ignoreRecord: true)->maxLength(100),
            TextInput::make('amazon_url')->label('Amazon URL (optional)')->nullable()->url()->rule('url:https')->regex('~^https://(?:[a-z0-9-]+\.)*amazon\.(?:com(?:\.[a-z]{2})?|[a-z]{2}|co\.[a-z]{2})/[^ ]+$~i')->maxLength(2048),
            static::money('retail_cents', 'Unit retail price (USD)'),
            static::money('cost_cents', 'Unit cost (USD)'),
            TextInput::make('available')->label('Opening quantity')->integer()->minValue(0)->maxValue(1000000)->default(0)->required()->visibleOn('create'),
            Select::make('status')->options(static::choices(['Active', 'Paused', 'Discontinued']))->default('Active')->required(),
            Grid::make(2)->columnSpanFull()->schema([
                FileUpload::make('guide_path')->label('Product guide (optional)')
                    ->hintAction(Action::make('previewGuide')->label('View PDF')->icon('heroicon-o-eye')
                        ->visible(fn (?Product $record) => $record?->hasPdfGuide() ?? false)
                        ->url(fn (?Product $record) => $record?->hasPdfGuide() ? route('filament.buyer.product-guide', $record) : null)
                        ->openUrlInNewTab()->tooltip('Open the saved PDF in a new tab'))
                    ->helperText('PDF, DOC or DOCX · Private · Up to '.static::uploadLimit(5).' MB')
                    ->disk('local')->visibility('private')->directory('buyer-guides')
                    ->acceptedFileTypes(['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'])
                    ->maxSize(5120)->preventFilePathTampering()->storeFileNamesIn('guide_name')
                    ->previewable(false)->downloadable(),
                FileUpload::make('image')->label('Product image')->image()->imagePreviewHeight('120')
                    ->helperText('JPG, PNG or WebP · Up to '.static::uploadLimit(4).' MB')
                    ->disk('public')->visibility('public')->directory('buyer-products')->preventFilePathTampering()
                    ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp'])->maxSize(4096),
            ]),
        ];
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('id', 'desc')->columns([
            ImageColumn::make('image')->disk('public')->visibility('public'),
            TextColumn::make('name')->description(fn (Product $record) => $record->brand)->searchable(['name', 'brand'])->sortable(),
            TextColumn::make('sku')->label('SKU')->searchable(),
            TextColumn::make('asin')->label('Amazon')->searchable()
                ->default(fn (Product $record) => $record->amazon_url ? 'View listing' : null)->placeholder('—')->url(fn (Product $record) => $record->amazon_url)->openUrlInNewTab(),
            TextColumn::make('guide_name')->label('Guide')->limit(24)->placeholder('—')
                ->url(fn (Product $record) => $record->hasPdfGuide() ? route('filament.buyer.product-guide', $record) : null)->openUrlInNewTab()
                ->icon(fn (Product $record) => $record->hasPdfGuide() ? 'heroicon-o-eye' : null)
                ->tooltip(fn (Product $record) => $record->guide_name)->toggleable(),
            TextColumn::make('category')->searchable()->toggleable(),
            static::usd('retail_cents', 'Retail'),
            static::usd('cost_cents', 'Cost'),
            TextColumn::make('available')->sortable()->badge()->color(fn ($state) => $state ? 'success' : 'warning'),
            TextColumn::make('status')->badge(),
        ])->filters([
            SelectFilter::make('status')->options(static::choices(['Active', 'Paused', 'Discontinued'])),
            SelectFilter::make('category')->options(fn () => Product::distinct()->pluck('category', 'category')),
        ])->recordActions([
            EditAction::make(),
            Action::make('stock')->label('Adjust stock')->schema([TextInput::make('delta')->integer()->required()->minValue(-1000000)->maxValue(1000000)->label('Units to add or remove')->helperText('Use a negative number to remove units.')])
                ->action(fn (Product $record, array $data) => BuyerWorkflow::adjustStock($record, $data['delta'])),
            Action::make('history')->slideOver()->modalSubmitAction(false)->modalContent(fn (Product $record) => view('buyer.product', ['product' => $record])),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageProducts::route('/')];
    }
}
