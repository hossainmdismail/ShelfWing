// Set Webflow's startup classes before the page renders.
document.documentElement.classList.add('w-mod-js')
if ('ontouchstart' in window || (window.DocumentTouch && document instanceof window.DocumentTouch)) {
  document.documentElement.classList.add('w-mod-touch')
}

const shelfwingRoot = new URL('../', document.currentScript.src)
// Keep preview submissions on this device, including Webflow newsletter forms.
document.addEventListener('submit', event => {
  const form = event.target
  if (!form.matches('form[action="#preview"]')) return
  event.preventDefault()
  event.stopImmediatePropagation()
  const notice = form.closest('.w-form').querySelector('.w-form-done')
  notice.textContent = 'Preview only. Your details have not been sent.'
  notice.setAttribute('role', 'status')
  notice.style.display = 'block'
}, true)

// Keep the published appearance by default. Opt in per page with ?expanded=1.
if (new URLSearchParams(location.search).get('expanded') === '1') {
  const sheet = document.createElement('link')
  sheet.rel = 'stylesheet'
  sheet.href = new URL('css/expanded.css', shelfwingRoot).href
  document.head.append(sheet)
}

// Add custom page interactions here.
document.addEventListener('DOMContentLoaded', () => {
  // Your code
})
