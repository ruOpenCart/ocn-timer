for (const clock of document.querySelectorAll('.ocn-timer time[data-seconds]')) {
  const end = Date.now() + Number(clock.dataset.seconds) * 1000
  clock.removeAttribute('data-seconds')
  function tick() {
    if (!clock.isConnected) return
    const left = Math.ceil((end - Date.now()) / 1000)
    if (left <= 0) return clock.closest('.ocn-timer').remove()
    const parts = [Math.floor(left / 3600) % 24, Math.floor(left / 60) % 60, left % 60]
    const days = Math.floor(left / 86400)
    clock.textContent = (days ? clock.dataset.days + ' · ' + days + '  ' : '') + parts.map(n => String(n).padStart(2, '0')).join(':')
    setTimeout(tick, 1000)
  }
  tick()
}
