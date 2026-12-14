(() => {
  const root = document.querySelector('.eden-lib')
  if (!root) return
  const print = root.querySelector('[data-print]')
  if (print) {
    print.hidden = false
    print.addEventListener('click', () => window.print())
  }
  const search = root.querySelector('#lib-find')
  if (!search) return
  const normalize = text => text.normalize('NFKC').toLowerCase().replace(/[^a-z0-9]+/g, ' ').trim()
  const cards = Array.from(root.querySelectorAll('[data-terms]'), node => ({
    node, text: normalize(node.textContent + ' ' + node.dataset.terms)
  }))
  const filter = () => {
    const words = normalize(search.value).split(/ +/)
    let count = 0
    for (const {node, text} of cards) {
      node.hidden = !words.every(word => text.includes(word))
      if (!node.hidden) count++
    }
    root.querySelector('[data-count]').textContent = count + (count === 1 ? ' guide' : ' guides')
    root.querySelector('[data-empty]').hidden = count !== 0
  }
  root.querySelector('.lib-search').hidden = false
  search.addEventListener('input', filter)
  root.querySelector('[data-clear]').addEventListener('click', () => {
    search.value = ''
    filter()
    search.focus()
  })
  filter()
})()
