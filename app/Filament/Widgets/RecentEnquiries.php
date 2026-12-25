<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ContactSubmissions\ContactSubmissionResource;
use App\Models\ContactSubmission;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class RecentEnquiries extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return ContactSubmissionResource::canViewAny();
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading('Recent enquiries')
            ->description(fn () => ContactSubmission::where('is_read', false)->count().' unread in Contact Inbox')
            ->query(ContactSubmission::query()->latest()->latest('id')->limit(5))
            ->paginated(false)
            ->headerActions([
                Action::make('inbox')->label('Open inbox')->icon('heroicon-o-inbox')->url(ContactSubmissionResource::getUrl()),
            ])
            ->columns([
                TextColumn::make('name')->limit(35)->weight('medium'),
                TextColumn::make('interest')->label('Interested in')->wrap(),
                TextColumn::make('is_read')->label('Status')->badge()
                    ->formatStateUsing(fn (bool $state) => $state ? 'Read' : 'Unread')
                    ->color(fn (bool $state) => $state ? 'gray' : 'warning'),
                TextColumn::make('created_at')->label('Received')->since()->dateTimeTooltip(),
            ])
            ->emptyStateIcon('heroicon-o-inbox')
            ->emptyStateHeading('No enquiries yet')
            ->emptyStateDescription('New messages from the contact form will appear here.');
    }
}
