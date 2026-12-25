<?php

namespace App\Filament\Buyer\Resources\Leads;

use App\Filament\Buyer\PortalResource;
use App\Filament\Buyer\Resources\Leads\Pages\ManageLeads;
use App\Models\Buyer\Activity;
use App\Models\Buyer\Lead;
use App\Models\Buyer\Tier;
use App\Support\BuyerWorkflow;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class LeadResource extends PortalResource
{
    protected static ?string $model = Lead::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $pluralModelLabel = 'Buyer Leads';

    protected static ?int $navigationSort = 1;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-user-plus';

    protected static string|\UnitEnum|null $navigationGroup = 'Buyers';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->whereDoesntHave('member');
    }

    protected static function fields(): array
    {
        return [
            ...static::contacts(),
            TextInput::make('source')->required()->default('Manual')->maxLength(100),
            DateTimePicker::make('applied_at')->label('Application date')->default(now())->seconds(false)->required(),
            Select::make('status')->options(static::choices(Lead::STATUSES))->default('New')->required(),
            Textarea::make('application')->label('Application details')->maxLength(2000)->columnSpanFull(),
        ];
    }

    public static function table(Table $table): Table
    {
        return $table->description('Convert approved leads to move them to Final Members. Cancelled leads are available under Filters → Archive.')->defaultSort('applied_at', 'desc')
            ->headerActions([Action::make('application')->label('Open application form')->url(fn () => route('buyer.apply'))->openUrlInNewTab()])
            ->columns([
                TextColumn::make('name')->description(fn (Lead $record) => $record->email)->searchable(['name', 'email'])->sortable(),
                TextColumn::make('phone')->searchable()->copyable(),
                TextColumn::make('location')->searchable(),
                TextColumn::make('source')->searchable(),
                TextColumn::make('applied_at')->date()->sortable(),
                TextColumn::make('status')->badge()->color(fn ($state) => match ($state) {
                    'Approved' => 'success','New' => 'info','Rejected' => 'danger',default => 'gray'
                }),
            ])->filters([
                TernaryFilter::make('archive')->label('Archive')->trueLabel('Archived only')->falseLabel('Current only')->placeholder('All leads')->default(false)
                    ->queries(true: fn ($query) => $query->whereNotNull('archived_at'), false: fn ($query) => $query->whereNull('archived_at'), blank: fn ($query) => $query),
                SelectFilter::make('status')->options(static::choices(Lead::STATUSES)),
                SelectFilter::make('source')->options(fn () => static::getEloquentQuery()->distinct()->pluck('source', 'source')),
            ])->recordActions([
                ViewAction::make(),
                EditAction::make()->label('Update'),
                Action::make('convert')->label('Convert')->icon('heroicon-o-user-plus')
                    ->visible(fn (Lead $record) => $record->status === 'Approved')
                    ->schema([static::tier()->default(fn () => Tier::where('level', 1)->value('id')), DatePicker::make('joined_on')->required()->default(today())])
                    ->action(function (Lead $record, array $data) {
                        $member = BuyerWorkflow::convert($record, $data['tier_id'], $data['joined_on']);
                        Notification::make()->title('Member created')->body($member->member_code)->success()->send();
                    }),
                Action::make('history')->modalContent(fn (Lead $record) => view('buyer.history', ['history' => Activity::where('lead_id', $record->id)->latest('id')->get()]))->modalSubmitAction(false),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageLeads::route('/')];
    }
}
