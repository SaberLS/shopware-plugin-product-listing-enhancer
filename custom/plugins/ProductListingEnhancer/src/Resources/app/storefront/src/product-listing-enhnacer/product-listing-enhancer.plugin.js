const { PluginBaseClass } = window

export default class ProductListingEnhancerPlugin extends PluginBaseClass {
  init() {
    this._initProductItems()
  }

  _initProductItems() {
    const items = document.querySelectorAll(
      '[data-product-listing-enhancer="true"]'
    )

    items.forEach(item => {
      this._initSingleItem(item)
    })
  }

  _initSingleItem(wrapper) {
    if (wrapper.dataset.initiated === 'true') return

    wrapper.dataset.initiated = 'true'

    const text = wrapper.querySelector('.product-additional-text')
    const btn = wrapper.querySelector('.product-additional-toggle')

    if (!btn || !text) return

    const readMore = btn.dataset.readMoreText
    const readLess = btn.dataset.readLessText

    btn.addEventListener('click', () => {
      text.classList.toggle('collapsed')
      const collapsed = text.classList.contains('collapsed')

      const label = collapsed ? readMore : readLess
      btn.innerText = label
    })
  }
}
