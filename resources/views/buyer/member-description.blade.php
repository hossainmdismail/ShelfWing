<div class="bm-person">
    @if ($record->profile_photo)
        <img class="bm-avatar" width="44" height="44" loading="lazy" alt=""
             src="{{ Storage::disk('local')->temporaryUrl($record->profile_photo, now()->addMinutes(15)) }}">
    @else
        <div class="bm-avatar bm-initial" aria-hidden="true">{{ Str::upper(Str::substr($record->name, 0, 1)) }}</div>
    @endif
    <div class="bm-details">
        <div class="bm-name">{{ $record->name }}</div>
        <div class="bm-email">{{ $record->email }}</div>
        @if ($record->units_pending > 0)
            <div class="bm-pending">
                <x-filament::badge color="warning" icon="heroicon-o-clock">
                    {{ number_format($record->units_pending) }} {{ Str::plural('unit', $record->units_pending) }} pending
                </x-filament::badge>
            </div>
        @endif
    </div>
</div>
