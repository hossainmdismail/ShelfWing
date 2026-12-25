@php
    $assignments = $member->assignments()->with(['tier', 'submissions'])->latest('id')->get();
    $pending = $assignments->whereIn('status', \App\Models\Buyer\Assignment::PENDING_STATUSES);
    $tabs = ['overview' => 'Overview', 'products' => 'Products', 'activity' => 'Activity history'];
@endphp

<div class="buyer-profile" wire:key="buyer-profile-{{ $member->id }}" x-data="{ tab: 'overview' }">
    <header class="bp-header">
        @if ($member->profile_photo)
            <img class="bp-avatar bp-photo" src="{{ Storage::disk('local')->temporaryUrl($member->profile_photo, now()->addMinutes(15)) }}" alt="">
        @else
            <div class="bp-avatar" aria-hidden="true">{{ Str::upper(Str::substr($member->name, 0, 1)) }}</div>
        @endif
        <div class="bp-identity">
            <div class="bp-line">
                <h2>{{ $member->name }}</h2>
                <x-filament::badge :color="match ($member->status) { 'Active' => 'success', 'Paused' => 'warning', default => 'gray' }">{{ $member->status }}</x-filament::badge>
                <x-filament::badge color="primary">Tier {{ $member->tier->level }} · {{ $member->tier->name }}</x-filament::badge>
            </div>
            <div class="bp-line bp-muted">
                <span>Member ID <code>{{ $member->member_code }}</code></span>
                <span>Joined {{ $member->joined_on->toFormattedDateString() }}</span>
                @if ($member->profile_url)
                    <a class="bp-link" href="{{ $member->profile_url }}" target="_blank" rel="noopener noreferrer">Open profile ↗</a>
                @endif
            </div>
        </div>
    </header>

    <dl class="bp-metrics">
        <div><dt>Units received</dt><dd>{{ number_format($member->units_received) }}</dd></div>
        <div><dt>Units in transit</dt><dd>{{ number_format($assignments->where('status', 'Shipped')->sum('quantity')) }}</dd></div>
        <div><dt>Delivered retail value (USD)</dt><dd>{{ '$'.number_format($member->received_cents / 100, 2) }}</dd></div>
    </dl>

    <x-filament::tabs label="Buyer information" role="tablist" class="bp-tabs"
        x-on:keydown.right.prevent="$event.target.nextElementSibling?.focus()"
        x-on:keydown.left.prevent="$event.target.previousElementSibling?.focus()">
        @foreach ($tabs as $key => $label)
            <x-filament::tabs.item role="tab" id="bp-tab-{{ $key }}" aria-controls="bp-{{ $key }}"
                alpine-active="tab === '{{ $key }}'" x-bind:aria-selected="tab === '{{ $key }}'"
                x-on:click="tab = '{{ $key }}'" :badge="$key === 'products' ? $assignments->count() : null">
                {{ $label }}
            </x-filament::tabs.item>
        @endforeach
    </x-filament::tabs>

    <div id="bp-overview" role="tabpanel" aria-labelledby="bp-tab-overview" x-show="tab === 'overview'" class="bp-stack">
        @if ($pending->isNotEmpty())
            <section class="bp-card">
                <div class="bp-line">
                    <h3><x-filament::icon icon="heroicon-o-truck" />Pending delivery</h3>
                    <x-filament::badge color="warning">{{ number_format($member->units_pending) }} {{ Str::plural('unit', $member->units_pending) }}</x-filament::badge>
                </div>
                @foreach ($pending as $item)
                    <div class="bp-order">
                        <div class="bp-line">
                            <strong>{{ $item->product_name }} × {{ $item->quantity }}</strong>
                            <x-filament::badge :color="$item->status === 'Shipped' ? 'info' : 'warning'">{{ $item->status }}</x-filament::badge>
                            <span class="bp-price">{{ '$'.number_format($item->quantity * $item->retail_cents / 100, 2) }} retail</span>
                        </div>
                        <div class="bp-meta bp-muted">
                            <span>Assignment #{{ $item->id }}</span>
                            <span>SKU {{ $item->sku }}</span>
                            <span>Assigned {{ $item->created_at->toFormattedDateString() }}</span>
                            @if ($item->shipped_at)<span>Shipped {{ $item->shipped_at->toFormattedDateString() }}</span>@endif
                        </div>
                        @if ($item->tracking)
                            <p><span class="bp-muted">Tracking</span> {{ $item->tracking }}</p>
                        @endif
                    </div>
                @endforeach
            </section>
        @endif
        <section class="bp-card">
            <h3><x-filament::icon icon="heroicon-o-identification" />Contact &amp; delivery</h3>
            <dl class="bp-fields">
                <div><dt>Email</dt><dd><a href="mailto:{{ $member->email }}">{{ $member->email }}</a></dd></div>
                <div><dt>Location</dt><dd>{{ $member->location }}</dd></div>
                <div><dt>Phone</dt><dd><a href="tel:{{ preg_replace('/[^+0-9]/', '', $member->phone) }}">{{ $member->phone }}</a></dd></div>
                <div><dt>WhatsApp</dt><dd>{{ $member->whatsapp ?: 'Not provided' }}</dd></div>
                @foreach (['preferred_contact' => 'Preferred contact', 'contact_hours' => 'Best time to contact', 'country' => 'Country', 'postal_code' => 'ZIP / postal code', 'address' => 'Delivery address', 'delivery_instructions' => 'Delivery instructions'] as $field => $label)
                    @if (filled($member->{$field}))
                        <div @class(['bp-wide' => in_array($field, ['address', 'delivery_instructions'])])><dt>{{ $label }}</dt><dd>{{ $member->{$field} }}</dd></div>
                    @endif
                @endforeach
            </dl>
        </section>
        @if (filled($member->product_interests) || filled($member->product_exclusions))
            <section class="bp-card">
                <h3><x-filament::icon icon="heroicon-o-cube" />Product preferences</h3>
                <dl class="bp-fields">
                    @if (filled($member->product_interests))
                        <div><dt>Preferred products</dt><dd>{{ $member->product_interests }}</dd></div>
                    @endif
                    @if (filled($member->product_exclusions))
                        <div><dt>Products to avoid</dt><dd>{{ $member->product_exclusions }}</dd></div>
                    @endif
                </dl>
            </section>
        @endif
        <section class="bp-card">
            <h3><x-filament::icon icon="heroicon-o-document-text" />Application</h3>
            <dl class="bp-fields">
                <div><dt>Source</dt><dd>{{ $member->lead->source }} · Lead #{{ $member->lead_id }}</dd></div>
                <div><dt>Applied on</dt><dd>{{ $member->lead->applied_at->toFormattedDateString() }}</dd></div>
                @if (filled($member->lead->application))
                    <div class="bp-wide"><dt>Application details</dt><dd>{{ $member->lead->application }}</dd></div>
                @endif
            </dl>
        </section>
        <section class="bp-card">
            <h3><x-filament::icon icon="heroicon-o-pencil-square" />Admin notes</h3>
            <p @class(['bp-muted' => blank($member->notes)])>{{ $member->notes ?: 'No notes yet.' }}</p>
        </section>
    </div>

    <div id="bp-products" role="tabpanel" aria-labelledby="bp-tab-products" x-cloak x-show="tab === 'products'" class="bp-stack">
        @forelse ($assignments as $row)
            <article class="bp-card">
                <header class="bp-order">
                    <div class="bp-line">
                        <h3>{{ $row->product_name }} × {{ $row->quantity }}</h3>
                        <x-filament::badge :color="match ($row->status) { 'Delivered' => 'success', 'Shipped' => 'info', 'Assigned' => 'warning', default => 'gray' }">{{ $row->status }}</x-filament::badge>
                        <strong class="bp-price">{{ '$'.number_format($row->quantity * $row->retail_cents / 100, 2) }} retail</strong>
                    </div>
                    <div class="bp-meta bp-muted">
                        <span>Assignment #{{ $row->id }}</span>
                        <span>SKU {{ $row->sku }}</span>
                        <span>{{ $row->tier->name }}</span>
                    </div>
                </header>
                <dl class="bp-fields">
                    @foreach (['Assigned' => $row->created_at, 'Shipped' => $row->shipped_at, 'Delivered' => $row->delivered_at, 'Cancelled' => $row->cancelled_at] as $label => $date)
                        @if ($date)
                            <div><dt>{{ $label }}</dt><dd>{{ $date->toFormattedDateString() }}</dd></div>
                        @endif
                    @endforeach
                    @if ($row->tracking)
                        <div class="bp-wide"><dt>Tracking</dt><dd>{{ $row->tracking }}</dd></div>
                    @endif
                </dl>
                @foreach ($row->submissions as $submission)
                    <div class="bp-feedback">
                        <strong>{{ $submission->type }}</strong> <span class="bp-muted">{{ $submission->created_at->toFormattedDateString() }}</span>
                        <p>{{ $submission->body }}</p>
                    </div>
                @endforeach
            </article>
        @empty
            <p class="bp-card bp-muted">No products assigned yet.</p>
        @endforelse
    </div>

    <div id="bp-activity" role="tabpanel" aria-labelledby="bp-tab-activity" x-cloak x-show="tab === 'activity'">
        @include('buyer.history', ['history' => $member->history()->get()])
    </div>
</div>
