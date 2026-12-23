(() => {
  const audit = document.querySelector('#listing-audit')
  if (!audit) return

  const tabs = [...audit.querySelectorAll('[role="tab"]')]
  const panels = tabs.map(tab => document.getElementById(tab.getAttribute('aria-controls')))
  const count = audit.querySelector('.audit-count')
  const play = audit.querySelector('.audit-play')
  const motion = matchMedia('(prefers-reduced-motion: reduce)')
  const meter = audit.querySelector('.audit-progress span').animate(
    [{ transform: 'scaleX(0)' }, { transform: 'scaleX(1)' }],
    { duration: 8000, fill: 'forwards' }
  )
  meter.pause()
  let index = 0
  let paused = motion.matches
  let visible = false

  function sync() {
    const reading = panels[index].contains(document.activeElement)
    if (paused || !visible || document.hidden || reading) meter.pause()
    else meter.play()
  }

  function setPaused(value) {
    paused = value
    play.setAttribute('aria-label', paused ? 'Play automatic tabs' : 'Pause automatic tabs')
    play.querySelector('path').setAttribute('d', paused ? 'M6 4l13 8-13 8Z' : 'M8 5v14M16 5v14')
    sync()
  }

  function show(next) {
    index = (next + tabs.length) % tabs.length
    tabs.forEach((tab, i) => {
      const active = i === index
      tab.setAttribute('aria-selected', String(active))
      tab.tabIndex = active ? 0 : -1
      panels[i].setAttribute('aria-hidden', String(!active))
      panels[i].tabIndex = active ? 0 : -1
    })
    count.textContent = [index + 1, tabs.length].map(n => String(n).padStart(2, '0')).join(' / ')
    meter.currentTime = 0
    sync()
  }

  tabs.forEach((tab, i) => {
    tab.addEventListener('click', () => show(i))
    tab.addEventListener('keydown', event => {
      const targets = { ArrowLeft: i - 1, ArrowRight: i + 1, Home: 0, End: tabs.length - 1 }
      if (!Object.hasOwn(targets, event.key)) return
      event.preventDefault()
      show(targets[event.key])
      tabs[index].focus()
    })
  })
  meter.onfinish = () => show(index + 1)
  audit.querySelector('.audit-next').addEventListener('click', () => show(index + 1))
  play.addEventListener('click', () => setPaused(!paused))
  motion.addEventListener('change', () => setPaused(motion.matches))
  document.addEventListener('visibilitychange', sync)
  audit.addEventListener('focusin', sync)
  audit.addEventListener('focusout', () => queueMicrotask(sync))
  setPaused(paused)
  new IntersectionObserver(([entry]) => {
    visible = entry.isIntersecting
    sync()
  }).observe(audit.querySelector('.audit-content'))
})()
