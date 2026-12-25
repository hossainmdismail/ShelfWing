<?php

namespace App\Filament\Buyer\Resources\Members\Pages;

use App\Filament\Buyer\Resources\Members\MemberResource;
use App\Models\Buyer\Member;
use App\Support\BuyerWorkflow;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageMembers extends ManageRecords
{
    protected static string $resource = MemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Add member')->icon('heroicon-o-user-plus')
                ->modalHeading('Add member')->modalDescription('For approved members without a pending application. For existing applications, use Convert in Buyer Leads.')
                ->slideOver()->modalWidth('4xl')->createAnother(false)
                ->using(fn (array $data): Member => BuyerWorkflow::registerMember($data)),
        ];
    }
}
