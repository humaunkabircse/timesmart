import {
  CURRENCY,
  ensureDataLayer,
  normalizeItem,
  normalizeItems,
  trackViewItemList,
  trackSelectItem,
  trackViewItem,
  trackAddToCart,
  trackRemoveFromCart,
  trackViewCart,
  trackBeginCheckout,
  trackAddShippingInfo,
  trackAddPaymentInfo,
  trackPurchase,
  hasTrackedPurchase,
  pushPageView,
  createIdStore,
} from './ecommerce'

import {
  metaPageView,
  metaViewContent,
  metaAddToCart,
  metaInitiateCheckout,
  metaAddPaymentInfo,
  metaPurchase,
} from './meta'

import { setupInertiaPageViews } from './pageview'

export {
  CURRENCY,
  ensureDataLayer,
  normalizeItem,
  normalizeItems,
  trackViewItemList,
  trackSelectItem,
  trackViewItem,
  trackAddToCart,
  trackRemoveFromCart,
  trackViewCart,
  trackBeginCheckout,
  trackAddShippingInfo,
  trackAddPaymentInfo,
  trackPurchase,
  hasTrackedPurchase,
  pushPageView,
  metaPageView,
  metaViewContent,
  metaAddToCart,
  metaInitiateCheckout,
  metaAddPaymentInfo,
  metaPurchase,
  setupInertiaPageViews,
}

const metaPurchaseIds = createIdStore('analytics_meta_purchase_ids')

/**
 * Fire browser purchase (dataLayer + Meta) with shared transaction id.
 *
 * - dataLayer: retried on later visits until GTM confirms it processed the event.
 * - Meta: fired once per transaction, independent of GTM (Pixel dedupes with CAPI by eventID).
 */
export function emitPurchaseBrowser(payload = {}) {
  const transactionId = payload.transaction_id
  if (!transactionId) {
    return false
  }

  // Decide before pushing: GTM may confirm (and record the id) synchronously.
  const shouldFireMeta = !metaPurchaseIds.has(transactionId) && !hasTrackedPurchase(transactionId)

  const fired = trackPurchase(payload)

  if (shouldFireMeta) {
    const metaFired = metaPurchase({
      items: payload.items,
      value: payload.value,
      eventId: transactionId,
    })
    if (metaFired) {
      metaPurchaseIds.add(transactionId)
    }
  }

  return fired
}
