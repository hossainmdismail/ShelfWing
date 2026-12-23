(() => {
  const results = document.querySelector('#results')
  if (!results) return

  const detail = results.querySelector('.results-detail')
  const tabs = [...results.querySelectorAll('.results-switch button')]
  const toggle = results.querySelector('.results-caption button')
  const motion = matchMedia('(prefers-reduced-motion: reduce)')
  let paused = motion.matches
  let visible = false
  let progress
  const card = results.querySelector('.rank-card')
  const position = card.querySelector('.rank-position')
  const number = card.querySelector('[data-result-rank]')
  const page = card.querySelector('[data-result-page]')
  const steps = card.querySelectorAll('.rank-steps li')
  const beforeDuration = 3600
  const afterDuration = 5000
  let frame
  let activeStep = -1
  let lastRank
  const ranks = [47, 38, 26, 18]
  const positions = [243, 148, 128, 36]

  // The sample ladder shows 20 positions per page. Read the tab's clock
  // so pausing, scrolling away and selecting a tab never split the animations.
  function draw() {
    const after = detail.classList.contains('is-after')
    const fraction = after ? 1 : Math.min(1, progress.currentTime / beforeDuration)
    const segment = fraction * (ranks.length - 1)
    const start = Math.min(Math.floor(segment), ranks.length - 2)
    const t = segment - start
    const interpolate = values => values[start] + (values[start + 1] - values[start]) * t
    const rank = Math.round(interpolate(ranks))
    position.setAttribute('transform', 'translate(9 ' + interpolate(positions) + ')')
    const current = Math.min(steps.length - 1, Math.floor(fraction * steps.length))
    if (activeStep !== current) {
      steps.forEach((item, i) => item.classList.toggle('is-current', i === current))
      activeStep = current
    }
    if (rank !== lastRank) {
      const sheet = Math.ceil(rank / 20)
      number.textContent = '#' + rank
      page.textContent = 'Page ' + sheet
      card.classList.toggle('is-won', sheet === 1)
      lastRank = rank
    }
    if (!after && progress.playState === 'running') frame = requestAnimationFrame(draw)
  }

  function sync() {
    if (!progress) return
    if (paused || document.hidden || !visible) progress.pause()
    else progress.play()
    cancelAnimationFrame(frame)
    draw()
  }

  function select(index) {
    if (progress) {
      progress.onfinish = null
      progress.cancel()
    }
    tabs.forEach((tab, i) => tab.setAttribute('aria-pressed', String(i === index)))
    detail.classList.toggle('is-after', index === 1)
    // The underline is the timer, so switching manually resets both together.
    progress = tabs[index].querySelector('span').animate(
      [{ transform: 'scaleX(0)' }, { transform: 'scaleX(1)' }],
      { duration: index === 0 ? beforeDuration : afterDuration, fill: 'forwards' }
    )
    progress.onfinish = () => select(1 - index)
    sync()
  }

  function setPaused(value) {
    paused = value
    toggle.setAttribute('aria-label', paused ? 'Play automatic comparison' : 'Pause automatic comparison')
    toggle.querySelector('path').setAttribute('d', paused ? 'M6 4l13 8-13 8Z' : 'M8 5v14M16 5v14')
    sync()
  }

  tabs.forEach((tab, index) => tab.addEventListener('click', () => select(index)))
  toggle.hidden = false
  toggle.addEventListener('click', () => setPaused(!paused))
  motion.addEventListener('change', () => setPaused(motion.matches))
  document.addEventListener('visibilitychange', sync)
  new IntersectionObserver(([entry]) => {
    visible = entry.isIntersecting
    sync()
  }).observe(results.querySelector('.results-card'))
  setPaused(paused)
  select(0)
})()
