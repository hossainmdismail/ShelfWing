@if ($logo->website)
    <a href="{{ $logo->website }}" aria-label="{{ $logo->alt ?: $logo->name }}" target="_blank" rel="noopener noreferrer">
@endif
@if ($logo->style === 'upload')
    <img class="partner-image" src="{{ $logo->mediaUrl('image') }}" alt="{{ $logo->alt ?: $logo->name }}" loading="lazy">
@elseif (in_array($logo->style, ['caps','ring','dot']))
    <div @class(['logo-item','is-caps'=>$logo->style === 'caps'])>
        @if ($logo->style !== 'caps')
            <div @class(['brand-dot','is-ring'=>$logo->style === 'ring'])></div>
        @endif
        @if ($logo->style === 'caps')
            {{ $logo->name }}
        @else
            <div>{{ $logo->name }}</div>
        @endif
    </div>
@else
    <svg role="img" aria-label="{{ $logo->alt ?: $logo->name }}"><use href="#brand-{{ $logo->style }}"/></svg>
@endif
@if ($logo->website)
    </a>
@endif
