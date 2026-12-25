<x-filament-widgets::widget>
    <x-filament::section heading="Quick links" icon="heroicon-o-link">
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,max(23rem,50% - 1rem)),1fr));gap:1rem 2rem">
            @foreach ($links as [$label, $url, $icon])
                <div
                    style="display:flex;align-items:center;flex-wrap:wrap;gap:.65rem"
                    x-data="{
                        copied: false, manual: false, timer: null,
                        async copyLink() {
                            clearTimeout(this.timer)
                            this.copied = this.manual = false
                            try {
                                await navigator.clipboard.writeText(this.$refs.url.value)
                                this.copied = true
                                this.timer = setTimeout(() => this.copied = false, 2200)
                            } catch {
                                this.manual = true
                                this.$refs.url.focus()
                                this.$refs.url.select()
                            }
                        }
                    }"
                >
                    <div style="flex:1 1 12rem;min-width:0">
                        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer"
                           style="display:inline-flex;align-items:center;gap:.45rem;font-size:.95rem;font-weight:600">
                            <x-filament::icon :icon="$icon" style="width:1.15rem;height:1.15rem;color:var(--primary-500)" />
                            {{ $label }}
                        </a>
                        <input x-ref="url" readonly type="text" value="{{ $url }}" aria-label="{{ $label }} URL"
                            x-on:click="$el.select()" style="display:block;width:100%;text-overflow:ellipsis;background:transparent;font-size:.825rem;opacity:.8;border:0;padding:0">
                    </div>
                    <div style="display:flex;gap:.5rem">
                        <x-filament::button color="gray" size="sm" icon="heroicon-m-clipboard-document"
                            aria-label="Copy {{ $label }} link" x-on:click="copyLink()">
                            <span role="status" x-text="copied ? 'Copied!' : 'Copy'">Copy</span>
                        </x-filament::button>
                        <x-filament::button tag="a" :href="$url" target="_blank" rel="noopener noreferrer"
                            size="sm" icon="heroicon-m-arrow-top-right-on-square" icon-position="after" aria-label="Open {{ $label }}">
                            Open
                        </x-filament::button>
                    </div>
                    <small role="status" x-cloak x-show="manual" style="flex-basis:100%">Automatic copy unavailable. Copy the selected link manually.</small>
                </div>
            @endforeach
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
