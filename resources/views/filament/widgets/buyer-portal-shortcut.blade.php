<x-filament-widgets::widget class="fi-account-widget">
    <x-filament::section>
        <x-filament::icon icon="heroicon-o-shopping-bag" style="width:2.25rem;height:2.25rem;flex:none;color:var(--primary-500)" />
        <div class="fi-account-widget-main" style="min-width:0">
            <h2 class="fi-account-widget-heading">Buyer Portal</h2>
            <p class="fi-account-widget-user-name">Members, products &amp; deliveries</p>
        </div>
        <x-filament::button tag="a" :href="route('filament.buyer.pages.dashboard')" icon="heroicon-m-arrow-right" icon-position="after" labeled-from="sm" aria-label="Open Buyer Portal">
            Open portal
        </x-filament::button>
    </x-filament::section>
</x-filament-widgets::widget>
