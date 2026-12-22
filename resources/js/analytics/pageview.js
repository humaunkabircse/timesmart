import { router } from '@inertiajs/vue3'
import { pushPageView } from './ecommerce'
import { metaPageView } from './meta'

const INITIAL_EVENT = 'page_view_initial'
// Inertia may emit a `navigate` event for the first page during boot; treat only that one as the initial load.
const BOOT_NAVIGATE_WINDOW_MS = 3000

let wired = false
let bootUrl = null
let bootNavigateSwallowed = false

function currentUrl() {
  return window.location.pathname + window.location.search
}

function pushInitialPageView() {
  // Wait one frame so Inertia <Head> has updated document.title.
  requestAnimationFrame(() => {
    pushPageView({
      event: INITIAL_EVENT,
      path: currentUrl(),
      title: document.title,
    })
  })
}

function trackSpaPageView() {
  pushPageView({
    path: currentUrl(),
    title: document.title,
  })
  metaPageView()
}

/**
 * Wire Inertia page views.
 *
 * - First full load: pushes `page_view_initial` (distinct name so it never double counts with GTM's
 *   built-in All Pages trigger). The initial Meta PageView still comes from the Blade Pixel snippet.
 * - Client-side navigations: pushes `page_view`, including repeat visits to the same URL.
 */
export function setupInertiaPageViews() {
  if (wired || typeof window === 'undefined') {
    return
  }
  wired = true
  bootUrl = currentUrl()

  pushInitialPageView()

  router.on('navigate', () => {
    const url = currentUrl()
    const isBootDuplicate = !bootNavigateSwallowed
      && url === bootUrl
      && (typeof performance === 'undefined' || performance.now() < BOOT_NAVIGATE_WINDOW_MS)

    if (isBootDuplicate) {
      bootNavigateSwallowed = true
      return
    }
    bootNavigateSwallowed = true

    // Defer so document.title from Inertia Head has updated
    requestAnimationFrame(() => {
      trackSpaPageView()
    })
  })
}
