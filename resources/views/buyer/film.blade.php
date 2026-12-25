<figure class="community-film">
    <div class="film-player" data-community-player>
        <video controls playsinline preload="metadata" width="1280" height="720"
               poster="{{ asset('assets/videos/community-poster.webp?v=2') }}" aria-label="ShelfWing community program">
            <source src="{{ $mobileVideo }}" media="(max-width: 760px)" type="video/mp4">
            <source src="{{ $desktopVideo }}" type="video/mp4">
            <a href="{{ $mobileVideo }}">Watch the community program video</a>
        </video>
        <button type="button" class="film-toggle" aria-label="Play community video" hidden>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M7 5a1.5 1.5 0 0 1 2.3-1.27l11 7a1.5 1.5 0 0 1 0 2.54l-11 7A1.5 1.5 0 0 1 7 19Z"/></svg>
        </button>
        <div class="film-tools" hidden>
            <button type="button" class="film-audio" aria-label="Mute">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M3 9h4l5-4v14l-5-4H3z"/>
                    <path class="sound-on" d="M16 8a6 6 0 0 1 0 8m3-11a10 10 0 0 1 0 14"/>
                    <path class="sound-off" d="m16 10 5 5m0-5-5 5"/>
                </svg>
            </button>
            <span class="film-time">0:00</span>
            <input type="range" min="0" max="48" value="0" step="0.1" aria-label="Video progress">
            <button type="button" class="film-expand" aria-label="Enter fullscreen">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path class="expand" d="M9 4H4v5m11-5h5v5M4 15v5h5m11-5v5h-5"/>
                    <path class="shrink" d="M4 9h5V4m11 5h-5V4M9 20v-5H4m11 5v-5h5"/>
                </svg>
            </button>
        </div>
    </div>
    <script src="{{ asset('assets/js/community-player.js') }}" defer></script>
    <figcaption><span>Community program</span><span>0:48</span></figcaption>
</figure>
