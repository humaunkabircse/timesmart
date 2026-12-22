# Tracking Handoff — GTM, GA4 & Meta

Internal guide for digital marketers configuring GA4, Meta Pixel, and Conversion API against this website’s `dataLayer`.

**Audience:** Digital marketer / GTM specialist  
**Currency:** `BDT`  
**Goal:** Attribute ads to real orders (not button clicks alone)

---

## 1. Where IDs are configured (site admin)

**Admin → SEO → Analytics / Tag Manager**

| Field | Purpose |
|--------|---------|
| Google Tag Manager Container ID | e.g. `GTM-PZCTGC53` — loads GTM on public storefront |
| Meta Pixel ID | Loads direct browser Pixel from the site |
| Meta Conversion API Access Token | Server-side Purchase (encrypted at rest) |
| Meta CAPI Test Event Code | Optional — Events Manager → Test events |

### Important rules
- Empty field = that script/API is **disabled**.
- If you fire Meta Pixel **only from GTM**, leave **Meta Pixel ID empty** on the site so Purchase is not double-counted.
- Prefer **one** Meta Purchase path:
  - **A)** Site Pixel + site CAPI (shared `eventID`), **or**
  - **B)** Meta tags only inside GTM  
  Do not enable both without matching `eventID` / careful dedupe.
- GTM/Pixel are **not** loaded on the admin panel.

### Where GTM loads
- All Inertia storefront pages (`app.blade.php`)
- Payment success / fail / cancel pages
- Standalone public Blade pages: login, register, forgot-password, 404, free-resource PDF viewer
- Not loaded on: admin panel, PDF/courier exports, emails, invoice iframe (it renders inside the success page)

---

## 2. How to inspect events (QA)

1. Open the site → browser DevTools → Console:
   ```js
   dataLayer
   ```
2. Or install **Google Tag Assistant / GTM Preview** and connect to the container.
   - Quick console logging: run `localStorage.setItem('tracking_debug', '1')` and reload to log every `dataLayer.push`. Remove with `localStorage.removeItem('tracking_debug')`.
3. For Meta: **Meta Pixel Helper** + Events Manager **Test events** (use test event code in admin if needed).

Suggested path:
**Home → listing → product detail → select variant → Purchase Now → checkout → place COD or pay SSL → success page → refresh success once**

Expect **one** `purchase` only (refresh must not create a second sale).

---

## 3. `dataLayer` event dictionary

Events are pushed by the website. Configure GTM tags to listen to these **Custom Event** names.

### Navigation
| Event | When | Notes |
|--------|------|--------|
| *(GTM built-in page view)* | First full page load | Use GTM All Pages / Configuration tag |
| `page_view_initial` | First full page load (every public page) | Fields: `page_path`, `page_title`. Distinct name so it never double counts with the built-in page view — only use it as a trigger if you need the custom fields |
| `page_view` | Inertia SPA route changes (including repeat visits to the same URL) | Fields: `page_path`, `page_title` |

### Browse / consider
| Event | When |
|--------|------|
| `view_item_list` | Handnotes / Courses / Video Lectures / Services listing pages |
| `select_item` | Click product from list, or select book/version/subject on detail |
| `view_item` | Open product or service detail |

### Cart
| Event | When |
|--------|------|
| `add_to_cart` | Add to cart succeeds |
| `remove_from_cart` | Item removed from cart |
| `view_cart` | Cart page loaded with items |

### Checkout
| Event | When |
|--------|------|
| `begin_checkout` | Purchase Now / Enroll Now / checkout page with items / service submit starting payment |
| `add_shipping_info` | Shipping thana selected and charges loaded (also guaranteed once right before the order is submitted) |
| `add_payment_info` | Payment method selected (`cod` / `sslcommerz`) — also guaranteed once for a defaulted/preselected method right before the order is submitted |

### Purchase (critical)
| Event | When |
|--------|------|
| `purchase` | Order successfully confirmed — **COD**, **free**, or **SSLCommerz/split after payment completed** |
| `purchase_meta` | Companion push with extra non-ecommerce params (see below) |

**Do not** treat pending/failed/cancelled SSL as purchase.

---

## 4. Ecommerce object shape

Before each ecommerce event the site clears previous state:

```js
dataLayer.push({ ecommerce: null });
dataLayer.push({
  event: 'purchase', // or view_item, begin_checkout, etc.
  ecommerce: { /* ... */ }
});
```

### Common fields
| Field | Type | Description |
|--------|------|-------------|
| `ecommerce.currency` | string | Always `BDT` |
| `ecommerce.value` | number | Order or line value |
| `ecommerce.items[]` | array | Line items |

### Item fields
| Field | Description |
|--------|-------------|
| `item_id` | Stable product/variant ID |
| `item_name` | Product title |
| `item_category` | e.g. `handnote-book`, `course`, `video-lecture-version`, `service` |
| `item_variant` | Book type/version/subject when available |
| `price` | Unit price |
| `quantity` | Quantity |

### Purchase-only fields
| Field | Description |
|--------|-------------|
| `ecommerce.transaction_id` | Invoice / order ID — **use as GA4 Transaction ID** |
| `ecommerce.value` | Order total |
| `ecommerce.shipping` | Courier charge |
| `ecommerce.tax` | Tax (often `0`) |
| `ecommerce.discount` | Discount when present |
| `ecommerce.payment_type` | `cod`, `sslcommerz`, or `split` |
| `ecommerce.items` | Purchased lines |

### Extra event: `purchase_meta`
Pushed after `purchase` (not inside `ecommerce`):

| Field | Description |
|--------|-------------|
| `transaction_id` | Same as ecommerce |
| `payment_type` | Payment method |
| `payment_processing_fee` | Fee amount when present |
| `gateway_tran_id` | SSLCommerz tran id when present |

---

## 5. Privacy (mandatory)

**Never map or send** customer PII from this site into GA4/Meta browser tags:

- Name, phone, email, street/address
- Billing division/district/thana as user identity

Server-side Meta CAPI may send **hashed** email/phone for Event Match Quality only. That hashing is done on the server — it does **not** appear in `dataLayer`.

---

## 6. Deduplication (read carefully)

| Layer | Rule |
|--------|------|
| Browser refresh on success | Site suppresses repeat `purchase` using `transaction_id` in `localStorage` (falls back to sessionStorage / memory) |
| GTM blocked or slow | A transaction is recorded as sent **only after GTM calls `eventCallback`**. If GTM never processed the event (ad blocker, not loaded), the next visit to the success page retries |
| Meta Pixel in browser | Fired once per transaction, independent of GTM (`analytics_meta_purchase_ids`) |
| GA4 | Use `transaction_id` so imports/retries don’t duplicate revenue |
| Meta Pixel + CAPI | Same `eventID` / `event_id` = invoice `transaction_id` |
| GTM Meta Purchase tag | If site Pixel already fires Purchase, **do not** add another Purchase tag without the same `eventID` |

---

## 7. Meta Pixel events (when Pixel ID is set on site)

| Site moment | Meta event |
|-------------|------------|
| First load / SPA navigate | `PageView` |
| Product/service detail / variant | `ViewContent` |
| Add to cart | `AddToCart` |
| Checkout start | `InitiateCheckout` |
| Payment method chosen | `AddPaymentInfo` |
| Order success | `Purchase` with `eventID` = `transaction_id` |

Server **Conversion API** sends `Purchase` once when COD is placed or SSL payment newly completes.

---

## 8. Suggested GTM setup checklist

1. **GA4 Configuration** tag (Measurement ID) — All Pages + SPA `page_view` Custom Event trigger.
2. **GA4 Event** tags for each ecommerce event above (`view_item`, `begin_checkout`, `purchase`, etc.).
3. Prefer **GA4 Ecommerce** variable reading `ecommerce` from dataLayer (or map fields explicitly).
4. **Purchase** tag: Transaction ID ← `ecommerce.transaction_id`; Value ← `ecommerce.value`; Items ← `ecommerce.items`; Currency ← `BDT`.
5. Optional: Custom parameter `payment_type` from `ecommerce.payment_type` or `purchase_meta`.
6. Meta: either configure tags in GTM **or** rely on site Pixel + CAPI — document which you chose.
7. Publish container only after Preview QA passes.

---

## 9. QA checklist (sign-off)

- [ ] GTM container ID saved in Admin SEO and visible in page source / Preview
- [ ] First load of every public page (incl. login, register, 404) fires `page_view_initial`
- [ ] SPA navigation fires `page_view` (not only first load)
- [ ] Listing → `view_item_list`; card click → `select_item`
- [ ] Detail → `view_item`; variant → `select_item`
- [ ] Purchase Now → `begin_checkout`
- [ ] Checkout: `add_shipping_info`, `add_payment_info`
- [ ] COD success → one `purchase` with correct total / shipping / items
- [ ] SSL success → one `purchase` only after payment success
- [ ] Refresh success page → **no second** `purchase`
- [ ] `transaction_id` matches invoice number on success page
- [ ] No name/email/phone/address in `dataLayer`
- [ ] Meta Test Events shows Purchase with matching `event_id` (if CAPI enabled)

---

## 10. Known scope notes

- Home page product strips may not fire `view_item_list` (dedicated listing pages do).
- Purchase payloads are always built for completed/COD orders: items missing an id or title get fallback values, and an aggregate item is used if an order has no items at all (the server logs a warning in these cases).
- Courses listing re-sends `view_item_list` (debounced) when the tag filter or sort order changes.
- Ad blockers / privacy settings can still stop GTM from loading; the retry logic only recovers purchases on a later visit.
- Refunds / admin order edits are **not** tracked as ecommerce refunds yet.

---

## 11. Contact / ownership

| Area | Owner |
|------|--------|
| Site `dataLayer` / Pixel / CAPI code | Development |
| GTM container, GA4 property, Meta ads events | Digital marketing |
| Admin SEO ID/token values | Marketing + admin access |

Questions about missing events or wrong amounts → escalate to development with: URL, order/invoice ID, screenshot of `dataLayer`, and GTM Preview timeline.
