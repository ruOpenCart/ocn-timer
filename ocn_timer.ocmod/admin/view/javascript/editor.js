(() => {
  const form = document.querySelector('[data-rule-editor]')
  if (!form) return
  const buttons = form.querySelectorAll('[data-pane]')
  for (const button of buttons) {
    button.addEventListener('click', () => {
      for (const other of buttons) {
        other.classList.toggle('active', other === button)
        other.setAttribute('aria-pressed', String(other === button))
      }
      for (const panel of form.querySelectorAll('[data-rule-panel]')) {
        panel.hidden = panel.id !== button.dataset.pane
      }
    })
  }

})()
