<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ClientStories\ClientStoryResource;
use App\Filament\Resources\Faqs\FaqResource;
use App\Filament\Resources\JournalPosts\JournalPostResource;
use App\Filament\Resources\PartnerLogos\PartnerLogoResource;
use App\Models\ClientStory;
use App\Models\Faq;
use App\Models\JournalPost;
use App\Models\PartnerLogo;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class WebsiteOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $pollingInterval = null;

    protected ?string $heading = 'Live website content';

    protected function getStats(): array
    {
        return [
            Stat::make('Journal posts', JournalPost::published()->count())
                ->icon('heroicon-o-newspaper')->url(JournalPostResource::getUrl()),
            Stat::make('Client stories', ClientStory::published()->count())
                ->icon('heroicon-o-chat-bubble-left-right')->url(ClientStoryResource::getUrl()),
            Stat::make('Partner logos', PartnerLogo::published()->count())
                ->icon('heroicon-o-building-office')->url(PartnerLogoResource::getUrl()),
            Stat::make('FAQs', Faq::published()->count())
                ->icon('heroicon-o-question-mark-circle')->url(FaqResource::getUrl()),
        ];
    }
}
