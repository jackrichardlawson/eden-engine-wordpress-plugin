(() => {
  const headers = document.querySelectorAll('[data-eden-wp-nav]')

  headers.forEach((header) => {
    const toggle = header.querySelector('[data-eden-wp-nav-toggle]')
    const panel = header.querySelector('[data-eden-wp-nav-panel]')
    const label = header.querySelector('[data-eden-wp-nav-label]')
    const science = header.querySelector('details')

    if (
      !(toggle instanceof HTMLButtonElement) ||
      !(panel instanceof HTMLElement) ||
      !(label instanceof HTMLElement)
    ) {
      return
    }

    const setOpen = (isOpen, restoreFocus = false) => {
      toggle.setAttribute('aria-expanded', String(isOpen))
      toggle.setAttribute('aria-label', isOpen ? 'Close primary navigation' : 'Open primary navigation')
      label.textContent = isOpen ? 'Close' : 'Menu'
      panel.classList.toggle('is-open', isOpen)
      if (!isOpen && science) science.open = false

      if (restoreFocus) {
        toggle.focus()
      }
    }

    toggle.addEventListener('click', () => {
      setOpen(toggle.getAttribute('aria-expanded') !== 'true')
    })

    panel.addEventListener('click', (event) => {
      if (event.target instanceof HTMLAnchorElement) {
        setOpen(false)
      }
    })

    const dismiss = (event) => {
      if (!header.contains(event.target)) setOpen(false)
      else if (science && !science.contains(event.target)) science.open = false
    }
    document.addEventListener('pointerdown', dismiss)
    document.addEventListener('focusin', dismiss)
    header.addEventListener('keydown', (event) => {
      if (event.key !== 'Escape') return
      if (science?.open) {
        science.open = false
        science.querySelector('summary')?.focus()
      } else if (toggle.getAttribute('aria-expanded') === 'true') {
        setOpen(false, true)
      }
    })
  })
})()
