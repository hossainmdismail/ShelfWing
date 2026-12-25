<?php

namespace App\Filament\Buyer\Resources\Members;

use App\Filament\Buyer\PortalResource;
use App\Filament\Buyer\Resources\Members\Pages\ManageMembers;
use App\Models\Buyer\Member;
use App\Models\Buyer\PaymentMethod;
use App\Models\Buyer\Tier;
use App\Support\MemberExport;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;

class MemberResource extends PortalResource
{
    protected static ?string $model = Member::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $pluralModelLabel = 'Final Members';

    protected static ?int $navigationSort = 2;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static string|\UnitEnum|null $navigationGroup = 'Buyers';

    protected static function fields(): array
    {
        $tabs = [
            Tab::make('Profile')->columns(2)->schema([
                static::tier()->default(fn () => Tier::where('level', 1)->value('id'))->native(false),
                Select::make('status')->options(static::choices(Member::STATUSES))->default('Active')->required(),
                FileUpload::make('profile_photo')->label('Profile photo')->image()->imagePreviewHeight('100')
                    ->disk('local')->visibility('private')->directory('buyer-profiles')->preventFilePathTampering()
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(2048)
                    ->helperText('Private · JPG, PNG or WebP · Up to 2 MB'),
                TextInput::make('profile_url')->label('Profile link')->placeholder('https://…')->url()->rule('url:https')->maxLength(2048),
                DatePicker::make('joined_on')->default(today())->required()->columnSpanFull(),
                ...static::contacts(),
            ]),
            Tab::make('Preferences')->columns(2)->schema([
                Select::make('preferred_contact')->label('Preferred contact')->options(static::choices(['Email', 'Phone', 'WhatsApp', 'SMS'])),
                TextInput::make('contact_hours')->label('Best time to contact')->placeholder('Weekdays, 9–11 am ET')->maxLength(100),
                TextInput::make('country')->maxLength(100),
                TextInput::make('postal_code')->label('ZIP / postal code')->maxLength(20),
                Textarea::make('delivery_instructions')->rows(2)->maxLength(1000)->columnSpanFull(),
                Textarea::make('product_interests')->label('Preferred products')->rows(3)->maxLength(1000),
                Textarea::make('product_exclusions')->label('Products to avoid')->rows(3)->maxLength(1000),
            ]),
        ];

        if (Gate::allows('viewAny', PaymentMethod::class)) {
            $tabs[] = Tab::make('Private references')->visibleOn('edit')->schema([
                Repeater::make('references')->label('Optional payment references')
                    ->defaultItems(0)->addActionLabel('Add reference')->reorderable(false)
                    ->deleteAction(fn (Action $action) => $action->visible(fn (array $arguments, Repeater $component) => blank($component->getState()[$arguments['item']]['id'] ?? null)))
                    ->columns(2)->schema([
                        Hidden::make('id')->rules(['nullable', 'integer', 'min:1']),
                        Select::make('provider')->options(static::choices(['Bank', 'PayPal', 'Crypto provider', 'Other']))->required(),
                        TextInput::make('bank_name')->label('Bank name only')->maxLength(120)->regex("/^[\pL\pM &.'-]+$/u"),
                        TextInput::make('holder')->label('Account holder name')->maxLength(120)->regex("/^[\pL\pM &.'-]+$/u"),
                        TextInput::make('reference')->label('Provider reference')->maxLength(64)->autocomplete('off')
                            ->regex('/^(?![0-9 +.-]+$)(?![A-Za-z0-9]{32,}$)(?!.*[0-9]{12,})[a-zA-Z0-9_.@+-]+$/')
                            ->helperText('Optional provider alias or PayPal email only. Never enter bank numbers, passwords, seed phrases or private keys.')->columnSpanFull(),
                        Toggle::make('is_active')->label('Active')->default(true),
                    ]),
            ]);
        }

        return [Tabs::make('Member details')->tabs($tabs)->columnSpanFull()];
    }

    private static function editMember(): EditAction
    {
        return EditAction::make()->slideOver()->modalWidth('4xl')
            ->mutateRecordDataUsing(function (Member $record, array $data): array {
                if (Gate::allows('viewAny', PaymentMethod::class)) {
                    $data['references'] = $record->paymentMethods()->get()->map(function (PaymentMethod $method) {
                        $method->logEvent('Opened payment details');

                        return $method->only(['id', 'provider', 'bank_name', 'holder', 'reference', 'is_active']);
                    })->all();
                }

                return $data;
            })
            ->using(function (Member $record, array $data): void {
                $references = Arr::pull($data, 'references', []);
                $tierId = Arr::pull($data, 'tier_id');
                $record->update($data);
                if ((int) $tierId !== (int) $record->tier_id) {
                    $record->update(['tier_id' => Tier::findOrFail($tierId)->id]);
                }
                foreach ($references as $reference) {
                    $id = Arr::pull($reference, 'id');
                    $values = Arr::only($reference, ['provider', 'bank_name', 'holder', 'reference', 'is_active']);
                    if ($id) {
                        $method = $record->paymentMethods()->findOrFail($id);
                        Gate::authorize('update', $method);
                        $method->update($values);
                    } else {
                        Gate::authorize('create', PaymentMethod::class);
                        $record->paymentMethods()->create($values);
                    }
                }
            });
    }

    public static function table(Table $table): Table
    {
        return $table->modifyQueryUsing(fn (Builder $query) => $query->withDeliveryTotals()->with('tier'))->defaultSort('joined_on', 'desc')
            ->description('Click a tier to change it. Use Edit to update the photo and profile details.')
            ->emptyStateDescription('Add an approved member here or convert an application in Buyer Leads.')
            ->headerActions([
                Action::make('export')->label('Export filtered CSV')->icon('heroicon-o-arrow-down-tray')->action(function ($livewire) {
                    abort_unless(static::canViewAny(), 403);

                    return MemberExport::download($livewire->getTableQueryForExport());
                }),
            ])
            ->columns([
                ViewColumn::make('name')->label('Name')->view('buyer.member-description')
                    ->searchable(['name', 'email', 'phone', 'whatsapp', 'member_code'])->sortable(),
                TextColumn::make('tier.name')->label('Tier')->badge()->icon('heroicon-m-pencil-square')->sortable()
                    ->tooltip('Change tier')->action(fn (ManageMembers $livewire, Member $record) => $livewire->mountTableAction('tier', (string) $record->id)),
                TextColumn::make('location')->searchable()->toggleable(),
                TextColumn::make('status')->badge()->color(fn ($state) => $state === 'Active' ? 'success' : 'gray'),
                TextColumn::make('joined_on')->date()->sortable()->toggleable(),
                TextColumn::make('units_received')->label('Received')->sortable(),
                static::usd('received_cents', 'Retail received'),
            ])->filters([
                SelectFilter::make('tier')->relationship('tier', 'name'),
                SelectFilter::make('status')->options(static::choices(Member::STATUSES)),
                SelectFilter::make('location')->searchable()->options(fn () => Member::distinct()->pluck('location', 'location')),
            ])->recordActions([
                Action::make('profile')->label('Buyer information')->icon('heroicon-o-identification')->slideOver()->modalWidth('4xl')
                    ->modalContent(fn (Member $record) => view('buyer.profile', ['member' => $record]))->modalSubmitAction(false)->modalCancelActionLabel('Close'),
                static::editMember(),
                Action::make('tier')->label('Change tier')->icon('heroicon-o-arrows-up-down')->modalHeading(fn (Member $record) => 'Change tier · '.$record->name)->schema([static::tier()])
                    ->modalContentFooter(fn (Member $record) => view('buyer.history', ['history' => $record->history()->whereIn('event', ['Joined', 'Tier changed'])->get()]))
                    ->fillForm(fn (Member $record) => ['tier_id' => $record->tier_id])
                    ->action(fn (Member $record, array $data) => $record->update(['tier_id' => Tier::findOrFail($data['tier_id'])->id])),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageMembers::route('/')];
    }
}
