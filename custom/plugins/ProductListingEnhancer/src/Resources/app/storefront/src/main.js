import ProductListingEnhancer from './product-listing-enhnacer/product-listing-enhancer.plugin'

const PluginManager = window.PluginManager
PluginManager.register(
  'ProductListingEnhancer',
  ProductListingEnhancer,
  '[data-product-listing-enhancer]'
)
