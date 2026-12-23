// The listing enters once. The search, metrics and connectors repeat together.
(() => {
  const root = document.querySelector('.seo-map')
  if (!root || !window.gsap) return

  gsap.matchMedia().add('(prefers-reduced-motion: no-preference)', () => {
    const select = gsap.utils.selector(root)
    const cards = select('[data-metric]')
    const query = select('.seo-header span')[0]
    const phrase = query.textContent
    const original = new Map()
    const listeners = new AbortController()
    const on = (target, event, fn) => target.addEventListener(event, fn, { signal: listeners.signal })
    // Keep the intro and repeating cues in sync, then leave time to read the results.
    const speed = 2.4
    const readingTime = 4
    const intro = gsap.timeline({ paused: true }).timeScale(speed)
    const loop = gsap.timeline({ paused: true, repeat: -1 }).timeScale(speed)
    const at = seconds => seconds / 1.5
    const rise = { opacity: 0, y: 6, duration: .45, ease: 'power2.out' }
    const sweep = 'power2.inOut'

    intro.from(select('.seo-listing'), { ...rise, y: 12, scale: .97, duration: .6 }, at(.1))
      .from(select('.seo-header div'), { clipPath: 'inset(0 100% 0 0)', duration: .6, ease: sweep }, at(.3))
      .from(select('.seo-thumbs img'), { ...rise, stagger: .08 }, at(.9))
      .from(select('.seo-photo'), { opacity: 0, scale: .96, duration: .45 }, at(1.1))
    select('.seo-info > *').forEach((item, i) => {
      intro.from(item, rise, at(1.3) + [0, .08, .16, .22, .28, .36][i])
    })

    // Drive text from the timeline so pausing also freezes typing and counters.
    function write(node, start, duration, format, ease = 'power2.out') {
      const state = { progress: 0 }
      loop.to(state, {
        progress: 1, duration: at(duration), ease,
        onUpdate() {
          const value = format(state.progress)
          if (node.textContent !== value) node.textContent = value
        }
      }, at(start))
    }
    write(query, .5, .9, p => phrase.slice(0, Math.round(p * phrase.length)) || phrase, 'none')

    const frame = select('.seo-frame')
    loop.from(frame, { clipPath: 'inset(0 50% round 24px)', duration: 1, ease: sweep }, at(2))
      .fromTo(select('.seo-frame rect'), { strokeDashoffset: .035 }, {
        strokeDashoffset: -1, duration: 1.5, ease: sweep
      }, at(2.15))
      .to(select('.seo-frame rect'), { opacity: 1, duration: .15, repeat: 1, repeatDelay: 1.2, yoyo: true }, at(2.15))
      .from(select('.seo-tag'), { opacity: 0, duration: .45 }, at(2.4))
      .from(select('.seo-network circle'), { opacity: 0, attr: { r: 1 }, duration: .35 }, at(3))

    function highlight(selector, start, end) {
      loop.to(select(selector), {
        borderColor: '#91bf16', boxShadow: '0 0 0 5px rgba(150,195,40,.2)',
        duration: .3, repeat: 1, repeatDelay: at(end - start) - .3, yoyo: true
      }, at(start))
    }
    highlight('.seo-header div', 5.3, 6.1)
    highlight('.seo-listing', 9, 9.5)
    highlight('.seo-frame', 12, 13.2)

    // Cue times for each card, line draw, traveling dot and line dimming.
    const cues = {
      keywords: [3.5, 4.6, 5, 5.9],
      rank: [5.5, 5.9, 6.2, 7.3],
      acos: [7.5, 7.9, 8.2, 9.3],
      sales: [9.5, 10, 11.4, 12]
    }
    for (const card of cards) {
      const key = card.dataset.metric
      const [appear, draw, pulse, dim] = cues[key]
      const wire = select('[data-line="' + key + '"] .seo-wire')
      const dot = select('[data-line="' + key + '"] .seo-flow')
      loop.from(card, { ...rise, y: 10, duration: .5 }, at(appear))
        .from(wire, { strokeDashoffset: 1, duration: .9, ease: sweep }, at(draw))
        .to(wire, { stroke: '#80a915', duration: .35 }, at(draw))
        .to(wire, { stroke: '#8da99a', duration: .35 }, at(dim))
        .fromTo(dot, { strokeDashoffset: .06 }, { strokeDashoffset: -1, duration: .9, ease: sweep }, at(pulse))
        .to(dot, { opacity: 1, duration: .12, repeat: 1, repeatDelay: .66, yoyo: true }, at(pulse))

      const value = card.querySelector('b')
      if (!value) continue
      original.set(value, value.textContent)
      loop.from(card.querySelector('.seo-change'), rise, at(key === 'sales' ? 9.8 : appear + .1))
      if (key === 'sales') {
        write(value, 9.8, 1.3, p => '$' + (74.1 + p * 50.4).toFixed(1) + 'K')
        continue
      }
      const start = appear + .8
      const before = card.querySelector('s')
      loop.from(card.querySelectorAll('.seo-change span, b'), rise, at(start))
        .from(before, { textDecorationLine: 'none', opacity: 1, duration: .01 }, at(start + .6))
        .from(value, { color: '#1b4a40', duration: .4 }, at(start + .6))
      write(value, start, .6, p => key === 'rank' ? '#' + Math.round(18 - 14 * p) : Math.round(32 - 14 * p) + '%')
    }
    loop.from(select('.seo-keyword'), { ...rise, stagger: at(.5) }, at(3.8))
      .fromTo(select('.seo-keyword i'), { '--progress': 0 }, { '--progress': 1, stagger: at(.5), duration: .8, ease: sweep }, at(4))
      .fromTo(select('.seo-rank'), { y: 4 }, { opacity: 1, y: 0, duration: .35, repeat: 1, repeatDelay: .05, yoyo: true }, at(6.9))
      .from(select('.seo-trend'), { strokeDashoffset: 1, duration: 1.3, ease: sweep }, at(9.9))
      .from(select('.seo-sales path[fill]'), { opacity: 0, duration: .8 }, at(9.9) + .5)
      .from(select('.seo-sales circle'), { opacity: 0, attr: { r: 1 }, duration: .3 }, at(11.2))
      .from(select('.seo-sales span'), rise, at(11.3))
      .from(select('.seo-benefits span'), { ...rise, stagger: at(.2) }, at(12))
      // A stationary pointer over an entering card must not block the other cards.
      .fromTo(cards, { pointerEvents: 'none' }, { pointerEvents: 'auto', duration: .01 })
      .to(select('.seo-metric, .seo-benefits span, .seo-wire, .seo-network circle, .seo-tag, .seo-frame'),
        { opacity: 0, duration: at(.8), ease: 'power1.inOut' }, '+=' + readingTime * speed)

    let visible = false
    let focused = null
    function sync() {
      const paused = !visible || document.hidden || !!focused
      intro.paused(paused)
      loop.paused(paused)
    }
    function focus(card) {
      if (focused === card) return
      focused = card
      root.classList.toggle('has-focus', !!card)
      cards.forEach(item => item.classList.toggle('is-focused', item === card))
      select('[data-line]').forEach(line => line.classList.toggle('is-focused', line.dataset.line === card?.dataset.metric))
      sync()
      const value = card?.querySelector('b')
      if (value) value.textContent = original.get(value)
    }
    for (const card of cards) {
      card.tabIndex = 0
      on(card, 'pointerenter', e => { if (e.pointerType === 'mouse') focus(card) })
      on(card, 'pointerleave', e => { if (e.pointerType === 'mouse') focus(null) })
      on(card, 'focus', () => { if (card.matches(':focus-visible')) focus(card) })
      on(card, 'blur', () => { if (focused === card) focus(null) })
      on(card, 'click', e => { if (e.pointerType !== 'mouse') focus(focused === card ? null : card) })
    }
    on(document, 'click', e => { if (!e.target.closest('[data-metric]')) focus(null) })
    on(document, 'visibilitychange', sync)
    const observer = new IntersectionObserver(([entry]) => {
      visible = entry.isIntersecting
      sync()
    })
    observer.observe(root)
    return () => {
      observer.disconnect()
      listeners.abort()
      root.classList.remove('has-focus')
      select('.is-focused').forEach(el => el.classList.remove('is-focused'))
      cards.forEach(card => card.removeAttribute('tabindex'))
      query.textContent = phrase
      original.forEach((text, node) => { node.textContent = text })
    }
  })
})()
