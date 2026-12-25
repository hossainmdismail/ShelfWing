(() => {
    const player = document.querySelector('[data-community-player]');
    if (!player) return;

    const video = player.querySelector('video');
    const toggle = player.querySelector('.film-toggle');
    const tools = player.querySelector('.film-tools');
    const audio = player.querySelector('.film-audio');
    const expand = player.querySelector('.film-expand');
    const slider = player.querySelector('input');
    const time = player.querySelector('.film-time');
    let timer;

    function reveal() {
        clearTimeout(timer);
        player.classList.remove('idle');
        if (!video.paused) {
            timer = setTimeout(() => player.classList.add('idle'), 2600);
        }
    }

    function playback() {
        const playing = !video.paused && !video.ended;
        player.classList.toggle('playing', playing);
        toggle.setAttribute('aria-label', playing ? 'Pause community video' : 'Play community video');
        tools.hidden = video.controls || video.ended || (!playing && video.currentTime === 0);
        reveal();
    }

    function progress() {
        if (!Number.isFinite(video.duration) || !video.duration) return;
        slider.max = video.duration;
        slider.value = video.currentTime;
        slider.style.setProperty('--played', (video.currentTime / video.duration * 100) + '%');
        const seconds = Math.floor(video.currentTime);
        time.textContent = Math.floor(seconds / 60) + ':' + String(seconds % 60).padStart(2, '0');
        slider.setAttribute('aria-valuetext', time.textContent + ' of 0:48');
    }

    function nativeControls() {
        toggle.hidden = tools.hidden = true;
        video.controls = true;
    }

    toggle.addEventListener('click', async () => {
        if (!video.paused) {
            video.pause();
            return;
        }
        try {
            await video.play();
        } catch (error) {
            if (error.name !== 'AbortError') nativeControls();
        }
    });
    for (const event of ['play', 'pause', 'ended']) video.addEventListener(event, playback);
    for (const event of ['loadedmetadata', 'timeupdate', 'seeked']) video.addEventListener(event, progress);
    for (const event of ['pointermove', 'pointerdown', 'keydown']) player.addEventListener(event, reveal);
    slider.addEventListener('input', () => {
        video.currentTime = Number(slider.value);
        progress();
    });
    audio.addEventListener('click', () => { video.muted = !video.muted; });
    video.addEventListener('volumechange', () => {
        player.classList.toggle('muted', video.muted);
        audio.setAttribute('aria-label', video.muted ? 'Unmute' : 'Mute');
    });

    function fullscreenState() {
        const active = (document.fullscreenElement || document.webkitFullscreenElement) === player;
        player.classList.toggle('expanded', active);
        expand.setAttribute('aria-label', active ? 'Exit fullscreen' : 'Enter fullscreen');
        reveal();
    }

    const enter = player.requestFullscreen || player.webkitRequestFullscreen;
    const exit = document.exitFullscreen || document.webkitExitFullscreen;
    expand.hidden = !enter && !video.webkitEnterFullscreen;
    expand.addEventListener('click', async () => {
        try {
            if (player.classList.contains('expanded')) await exit.call(document);
            else if (enter) await enter.call(player);
            else video.webkitEnterFullscreen();
        } catch {
            nativeControls();
        }
    });
    document.addEventListener('fullscreenchange', fullscreenState);
    document.addEventListener('webkitfullscreenchange', fullscreenState);
    video.controls = false;
    toggle.hidden = false;
    progress();
    playback();
})();
