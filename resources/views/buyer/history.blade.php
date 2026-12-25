<x-filament::section heading="Activity history">
    @forelse ($history->loadMissing('actor') as $entry)
        <div style="padding: .75rem 0; border-bottom: 1px solid #8883; overflow-wrap:anywhere">
            <strong>{{ $entry->entity }} #{{ $entry->record_id }} · {{ $entry->event }}</strong>
            <p>{{ $entry->summary() }}</p>
            @if ($entry->profile_changes)
                <details>
                    <summary>Profile changes</summary>
                    @foreach ($entry->profile_changes as $field => $values)
                        <p>{{ Str::headline($field) }} · {{ $values['from'] ?? '—' }} → {{ $values['to'] ?? '—' }}</p>
                    @endforeach
                </details>
            @endif
            <small>{{ $entry->created_at->format('M j, Y H:i') }} UTC · {{ $entry->actor?->name ?? 'Application / system' }}</small>
        </div>
    @empty
        No activity yet.
    @endforelse
</x-filament::section>
