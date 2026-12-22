import { CURRENCY, normalizeItems } from './ecommerce'

function hasFbq() {
  return typeof window !== 'undefined' && typeof window.fbq === 'function'
}

function toNumber(value, fallback = 0) {
  const n = Number(value)
  return Number.isFinite(n) ? n : fallback
}

function contentIds(items) {
  return normalizeItems(items).map((item) => item.item_id)
}

function contents(items) {
  return normalizeItems(items).map((item) => ({
    id: item.item_id,
    quantity: item.quantity,
    item_price: item.price,
  }))
}

function numItems(items) {
  return normalizeItems(items).reduce((sum, item) => sum + item.quantity, 0)
}

function valueOf(items, value) {
  if (value != null) {
    return toNumber(value)
  }
  return normalizeItems(items).reduce((sum, item) => sum + item.price * item.quantity, 0)
}

export function metaPageView() {
  if (!hasFbq()) return
  window.fbq('track', 'PageView')
}

export function metaViewContent({ items = [], value, contentName, contentType = 'product' } = {}) {
  if (!hasFbq()) return
  const normalized = normalizeItems(items)
  window.fbq('track', 'ViewContent', {
    content_ids: contentIds(normalized),
    content_type: contentType,
    content_name: contentName || normalized[0]?.item_name,
    contents: contents(normalized),
    value: valueOf(normalized, value),
    currency: CURRENCY,
  })
}

export function metaAddToCart({ items = [], value } = {}) {
  if (!hasFbq()) return
  const normalized = normalizeItems(items)
  window.fbq('track', 'AddToCart', {
    content_ids: contentIds(normalized),
    content_type: 'product',
    contents: contents(normalized),
    value: valueOf(normalized, value),
    currency: CURRENCY,
  })
}

export function metaInitiateCheckout({ items = [], value } = {}) {
  if (!hasFbq()) return
  const normalized = normalizeItems(items)
  window.fbq('track', 'InitiateCheckout', {
    content_ids: contentIds(normalized),
    contents: contents(normalized),
    num_items: numItems(normalized),
    value: valueOf(normalized, value),
    currency: CURRENCY,
  })
}

export function metaAddPaymentInfo({ items = [], value } = {}) {
  if (!hasFbq()) return
  const normalized = normalizeItems(items)
  window.fbq('track', 'AddPaymentInfo', {
    content_ids: contentIds(normalized),
    contents: contents(normalized),
    value: valueOf(normalized, value),
    currency: CURRENCY,
  })
}

/**
 * Fire Meta Purchase with eventID for Pixel↔CAPI dedupe.
 * Caller should enforce browser-side purchase dedupe first.
 */
export function metaPurchase({ items = [], value, eventId, numItems: num } = {}) {
  if (!hasFbq() || !eventId) return false
  const normalized = normalizeItems(items)
  window.fbq(
    'track',
    'Purchase',
    {
      content_ids: contentIds(normalized),
      contents: contents(normalized),
      num_items: num != null ? num : numItems(normalized),
      value: valueOf(normalized, value),
      currency: CURRENCY,
    },
    { eventID: String(eventId) }
  )
  return true
}
