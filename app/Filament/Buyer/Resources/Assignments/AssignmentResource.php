<?php

namespace App\Filament\Buyer\Resources\Assignments;

use App\Filament\Buyer\PortalResource;
use App\Filament\Buyer\Resources\Assignments\Pages\ManageAssignments;
use App\Models\Buyer\Assignment;
use App\Models\Buyer\Product;
use App\Support\BuyerWorkflow;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AssignmentResource extends PortalResource
{
    protected static ?string $model = Assignment::class;

    protected static ?string $recordTitleAttribute = 'product_name';

    protected static ?string $pluralModelLabel = 'Product Assignments';

    protected static ?int $navigationSort = 2;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-truck';

    protected static string|\UnitEnum|null $navigationGroup = 'Distribution';

    public static function table(Table $table): Table
    {
        return $table->defaultSort('id', 'desc')
            ->heading('Product assignments')
            ->description('Stock is reserved on assignment. Only delivered units count toward received retail value.')
            ->headerActions([
                Action::make('assign')->label('Assign product')->icon('heroicon-o-plus')
                    ->schema([
                        static::member(true),
                        Select::make('product_id')->label('Available product')->required()->searchable()
                            ->options(fn () => Product::where('status', 'Active')->where('available', '>', 0)->orderBy('name')->get()->mapWithKeys(fn (Product $p) => [$p->id => $p->name.' · '.$p->sku.' ('.$p->available.' available)'])),
                        TextInput::make('quantity')->required()->integer()->minValue(1)->maxValue(1000000)->default(1),
                    ])->action(fn (array $data) => BuyerWorkflow::assign($data['member_id'], $data['product_id'], $data['quantity'])),
            ])->columns([
                TextColumn::make('id')->label('#')->sortable(),
                TextColumn::make('member.name')->searchable()->description(fn (Assignment $record) => $record->member->member_code),
                TextColumn::make('product_name')->searchable(['product_name', 'sku'])->description(fn (Assignment $record) => $record->sku),
                TextColumn::make('tier.name')->label('Assigned tier')->badge(),
                TextColumn::make('quantity')->label('Units'),
                TextColumn::make('retail_total')->label('Retail value')->state(fn (Assignment $record) => $record->retail_cents * $record->quantity)->money('USD', divideBy: 100),
                TextColumn::make('status')->badge()->color(fn ($state) => match ($state) {
                    'Delivered' => 'success','Cancelled' => 'gray','Shipped' => 'info',default => 'warning'
                }),
                TextColumn::make('created_at')->label('Assigned')->date()->sortable(),
                TextColumn::make('tracking')->searchable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('delivered_at')->date()->toggleable(),
            ])->filters([
                SelectFilter::make('status')->options(static::choices(array_keys(Assignment::NEXT))),
                SelectFilter::make('member')->relationship('member', 'name')->searchable(),
                SelectFilter::make('product')->relationship('product', 'name')->searchable(),
                SelectFilter::make('tier')->relationship('tier', 'name'),
            ])->recordActions([
                ViewAction::make(),
                Action::make('delivery')->label('Update delivery')->visible(fn (Assignment $record) => ! empty(Assignment::NEXT[$record->status]))
                    ->schema([
                        Select::make('status')->options(fn (Assignment $record) => static::choices(Assignment::NEXT[$record->status]))->required()->live()
                            ->helperText('Delivery is final. Cancel only when the units are back in stock.'),
                        TextInput::make('tracking')->maxLength(255)->visible(fn (Get $get) => $get('status') === 'Shipped'),
                    ])->action(fn (Assignment $record, array $data) => BuyerWorkflow::transition($record, $data['status'], $data['tracking'] ?? null)),
                Action::make('feedback')->visible(fn (Assignment $record) => $record->status === 'Delivered')
                    ->label('Add feedback')->modalDescription('Record private product feedback only. Do not tie rewards to public posts.')
                    ->schema([
                        Select::make('type')->options(static::choices(['Product feedback', 'Delivery issue', 'Follow-up']))->required(),
                        Textarea::make('body')->label('Submission')->maxLength(5000)->required()->rows(5),
                    ])->action(function (Assignment $record, array $data) {
                        abort_unless($record->status === 'Delivered', 403);
                        $record->submissions()->create($data);
                    }),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('member.name'), TextEntry::make('product_name'), TextEntry::make('sku'), TextEntry::make('tier.name'),
            TextEntry::make('quantity'), TextEntry::make('status'), TextEntry::make('retail_cents')->label('Unit retail')->money('USD', divideBy: 100),
            TextEntry::make('cost_cents')->label('Unit cost')->money('USD', divideBy: 100),
            TextEntry::make('tracking'), TextEntry::make('created_at')->dateTime(), TextEntry::make('shipped_at')->dateTime(),
            TextEntry::make('delivered_at')->dateTime(), TextEntry::make('cancelled_at')->dateTime(),
            TextEntry::make('submissions.body')->listWithLineBreaks()->columnSpanFull(),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageAssignments::route('/')];
    }
}
