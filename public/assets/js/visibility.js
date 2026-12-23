(() => {
  const demo = document.querySelector('.rank-demo')
  if (!demo || !window.gsap || !window.ScrollTrigger) return

  gsap.matchMedia().add('(prefers-reduced-motion: no-preference)', () => {
    const find = gsap.utils.selector(demo)
    const rank = find('[data-rank]')[0]
    const page = find('[data-page]')[0]
    const replay = find('.rank-replay')[0]
    const progress = { value: 0 }

    function render() {
      rank.textContent = '#' + Math.round(200 - 155 * progress.value)
      page.textContent = 10 - Math.floor(9 * progress.value)
    }

    const timeline = gsap.timeline({
      paused: true,
      defaults: { ease: 'power2.out' }
    })
    timeline.from(find('.rank-query'), { y: 10, opacity: 0, duration: .45 })
      .from(find('.rank-result'), { y: 16, opacity: 0, stagger: .12, duration: .5 }, .16)
      .from(find('.rank-page, .rank-score'), { opacity: 0, y: 8, duration: .4 }, .55)
      .from(find('.rank-path'), { opacity: 0, duration: .3 }, .7)
      .from(find('.rank-tip'), { opacity: 0, x: 12, duration: .4 }, .85)
      .to(find('.rank-path'), { strokeDashoffset: -65, ease: 'none', duration: 2.5 }, .7)
      .fromTo(progress, { value: 0 }, { value: 1, duration: 2.25, ease: 'power1.inOut', onUpdate: render }, 1)
      .fromTo(find('.rank-page, .rank-score'), { scale: 1 }, {
        scale: 1.055, transformOrigin: '50% 50%', duration: .2, repeat: 1, yoyo: true
      }, 3.25)

    const restart = () => {
      progress.value = 0
      render()
      timeline.restart()
    }
    render()
    replay.hidden = false
    replay.addEventListener('click', restart)
    ScrollTrigger.create({ trigger: demo, start: 'top 70%', once: true, onEnter: restart })
    return () => {
      replay.removeEventListener('click', restart)
      replay.hidden = true
      rank.textContent = '#45'
      page.textContent = '1'
    }
  })
})()
