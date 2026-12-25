<x-filament::section heading="Assignment history">
    @forelse ($assignments as $row)
        <div style="padding:.8rem 0;border-bottom:1px solid #8883">
            <strong>#{{ $row->id }} · {{ $row->product_name }} × {{ $row->quantity }}</strong>
            <x-filament::badge :color="$row->status === 'Delivered' ? 'success' : 'gray'">{{ $row->status }}</x-filament::badge>
            <p>{{ $row->member->name }} · {{ $row->tier->name }} · {{ $row->sku }} · {{ '$'.number_format($row->quantity * $row->retail_cents / 100, 2) }} retail</p>
            <small>Assigned {{ $row->created_at->toFormattedDateString() }}
                @if ($row->tracking) · Tracking {{ $row->tracking }} @endif
                @if ($row->delivered_at) · Delivered {{ $row->delivered_at->toFormattedDateString() }} @endif
            </small>
            @foreach ($row->submissions as $submission)
                <p style="margin-top:.5rem;overflow-wrap:anywhere"><strong>{{ $submission->type }}</strong> · {{ $submission->created_at->toFormattedDateString() }}</p>
                <p style="white-space:pre-wrap">{{ $submission->body }}</p>
            @endforeach
        </div>
    @empty
        No products assigned yet.
    @endforelse
</x-filament::section>
