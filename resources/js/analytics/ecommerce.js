const CURRENCY = 'BDT'
const PURCHASE_STORAGE_KEY = 'analytics_purchase_ids'
const MAX_STORED_IDS = 200

function ensureDataLayer() {
  if (typeof window === 'undefined') {
    return []
  }
  window.dataLayer = window.dataLayer || []
  return window.dataLayer
}

function isDebugEnabled() {
  try {
    return (
      (typeof import.meta !== 'undefined' && import.meta.env && import.meta.env.DEV)
      || window.localStorage.getItem('tracking_debug') === '1'
    )
  } catch {
    return false
  }
}

function debugWarn(message, context = {}) {
  if (isDebugEnabled()) {
    // eslint-disable-next-line no-console
    console.warn(`[analytics] ${message}`, context)
  }
}

function toNumber(value, fallback = 0) {
  const n = Number(value)
  return Number.isFinite(n) ? n : fallback
}

function slugify(value) {
  return String(value ?? '')
    .toLowerCase()
    .trim()
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/^-+|-+$/g, '')
}

/**
 * Normalize a line item to GA4 ecommerce item shape (no PII).
 * Items are never dropped: a missing id falls back to a slug of the name.
 */
export function normalizeItem(item = {}) {
  const quantity = Math.max(1, Math.round(toNumber(item.quantity, 1)))
  const price = toNumber(item.price ?? item.item_price, 0)
  const name = String(item.item_name ?? item.name ?? item.title ?? 'Item')

  let itemId = String(item.item_id ?? item.id ?? item.itemId ?? '').trim()
  if (itemId === '') {
    itemId = slugify(name) || 'unknown-item'
    debugWarn('Item had no id, using fallback id', { item_name: name, item_id: itemId })
  }

  return {
    item_id: itemId,
    item_name: name,
    item_category: item.item_category ?? item.category ?? item.type ?? undefined,
    item_variant: item.item_variant ?? item.variant ?? undefined,
    price,
    quantity,
  }
}

export function normalizeItems(items = []) {
  return (Array.isArray(items) ? items : []).map(normalizeItem)
}

function pushEcommerce(event, ecommerce = {}, extra = {}) {
  const dataLayer = ensureDataLayer()
  dataLayer.push({ ecommerce: null })
  dataLayer.push({
    event,
    ecommerce: {
      currency: CURRENCY,
      ...ecommerce,
    },
    ...extra,
  })
}

function sumItemsValue(items) {
  return items.reduce((sum, item) => sum + toNumber(item.price) * toNumber(item.quantity, 1), 0)
}

export function trackViewItemList({ itemListId, itemListName, items = [] } = {}) {
  const normalized = normalizeItems(items)
  pushEcommerce('view_item_list', {
    item_list_id: itemListId,
    item_list_name: itemListName,
    items: normalized,
  })
}

export function trackSelectItem({ itemListId, itemListName, items = [] } = {}) {
  const normalized = normalizeItems(items)
  pushEcommerce('select_item', {
    item_list_id: itemListId,
    item_list_name: itemListName,
    items: normalized,
  })
}

export function trackViewItem({ items = [], value } = {}) {
  const normalized = normalizeItems(items)
  pushEcommerce('view_item', {
    value: value != null ? toNumber(value) : sumItemsValue(normalized),
    items: normalized,
  })
}

export function trackAddToCart({ items = [], value } = {}) {
  const normalized = normalizeItems(items)
  pushEcommerce('add_to_cart', {
    value: value != null ? toNumber(value) : sumItemsValue(normalized),
    items: normalized,
  })
}

export function trackRemoveFromCart({ items = [], value } = {}) {
  const normalized = normalizeItems(items)
  pushEcommerce('remove_from_cart', {
    value: value != null ? toNumber(value) : sumItemsValue(normalized),
    items: normalized,
  })
}

export function trackViewCart({ items = [], value } = {}) {
  const normalized = normalizeItems(items)
  pushEcommerce('view_cart', {
    value: value != null ? toNumber(value) : sumItemsValue(normalized),
    items: normalized,
  })
}

export function trackBeginCheckout({ items = [], value, coupon } = {}) {
  const normalized = normalizeItems(items)
  const payload = {
    value: value != null ? toNumber(value) : sumItemsValue(normalized),
    items: normalized,
  }
  if (coupon) {
    payload.coupon = coupon
  }
  pushEcommerce('begin_checkout', payload)
}

export function trackAddShippingInfo({ items = [], value, shippingTier } = {}) {
  const normalized = normalizeItems(items)
  const payload = {
    value: value != null ? toNumber(value) : sumItemsValue(normalized),
    items: normalized,
  }
  if (shippingTier) {
    payload.shipping_tier = shippingTier
  }
  pushEcommerce('add_shipping_info', payload)
}

export function trackAddPaymentInfo({ items = [], value, paymentType } = {}) {
  const normalized = normalizeItems(items)
  const payload = {
    value: value != null ? toNumber(value) : sumItemsValue(normalized),
    items: normalized,
  }
  if (paymentType) {
    payload.payment_type = paymentType
  }
  pushEcommerce('add_payment_info', payload)
}

/**
 * Remembers transaction ids across page loads. Falls back from localStorage to sessionStorage
 * to memory, so a purchase is still pushed at most once per page even if storage is unavailable.
 */
export function createIdStore(storageKey) {
  const memory = new Set()

  const read = () => {
    const ids = new Set(memory)
    ;['localStorage', 'sessionStorage'].forEach((storageName) => {
      try {
        const raw = window[storageName].getItem(storageKey)
        const parsed = raw ? JSON.parse(raw) : []
        if (Array.isArray(parsed)) {
          parsed.forEach((id) => ids.add(String(id)))
        }
      } catch {
        // storage unavailable
      }
    })
    return ids
  }

  return {
    has(id) {
      return read().has(String(id))
    },
    add(id) {
      const value = String(id)
      memory.add(value)
      const ids = Array.from(read())
      if (!ids.includes(value)) {
        ids.push(value)
      }
      const serialized = JSON.stringify(ids.slice(-MAX_STORED_IDS))
      try {
        window.localStorage.setItem(storageKey, serialized)
        return
      } catch {
        // fall through to sessionStorage
      }
      try {
        window.sessionStorage.setItem(storageKey, serialized)
      } catch {
        // memory only
      }
    },
  }
}

const purchaseIds = createIdStore(PURCHASE_STORAGE_KEY)
// Transactions already pushed during this page session (guards re-renders / double mounts).
const pushedThisSession = new Set()

export function hasTrackedPurchase(transactionId) {
  if (!transactionId) {
    debugWarn('Purchase skipped: missing transaction_id')
    return true
  }
  return purchaseIds.has(transactionId)
}

/**
 * Push GA4 purchase. Returns false if deduped / invalid.
 *
 * The transaction is only remembered once GTM calls `eventCallback` (i.e. GTM actually
 * processed the event). If GTM is blocked or not loaded, the next visit will retry.
 */
export function trackPurchase(payload = {}) {
  const transactionId = payload.transaction_id
  if (!transactionId || hasTrackedPurchase(transactionId)) {
    if (transactionId) {
      debugWarn('Purchase skipped: already tracked', { transaction_id: transactionId })
    }
    return false
  }

  const key = String(transactionId)
  if (pushedThisSession.has(key)) {
    debugWarn('Purchase skipped: already pushed in this page session', { transaction_id: key })
    return false
  }
  pushedThisSession.add(key)

  const items = normalizeItems(payload.items)
  const ecommerce = {
    transaction_id: key,
    value: toNumber(payload.value),
    shipping: toNumber(payload.shipping, 0),
    tax: toNumber(payload.tax, 0),
    items,
  }

  if (payload.discount != null) {
    ecommerce.discount = toNumber(payload.discount)
  }
  if (payload.payment_type) {
    ecommerce.payment_type = payload.payment_type
  }
  if (payload.coupon) {
    ecommerce.coupon = payload.coupon
  }

  pushEcommerce('purchase', ecommerce, {
    eventCallback: () => {
      purchaseIds.add(key)
    },
  })

  // Extra non-ecommerce params for GTM (still no PII)
  ensureDataLayer().push({
    event: 'purchase_meta',
    transaction_id: key,
    payment_type: payload.payment_type || null,
    payment_processing_fee: payload.payment_processing_fee != null
      ? toNumber(payload.payment_processing_fee)
      : null,
    gateway_tran_id: payload.gateway_tran_id || null,
  })

  return true
}

export function pushPageView({ event = 'page_view', path, title } = {}) {
  ensureDataLayer().push({
    event,
    page_path: path || (typeof window !== 'undefined' ? window.location.pathname + window.location.search : ''),
    page_title: title || (typeof document !== 'undefined' ? document.title : ''),
  })
}

export { CURRENCY, ensureDataLayer }
