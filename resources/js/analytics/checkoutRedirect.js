import { router } from '@inertiajs/vue3'

/**
 * Stay inside the Inertia app (and the already-loaded GTM container) for
 * same-origin success pages. Payment gateways still use a full navigation.
 */
export function followCheckoutRedirect(url) {
  if (!url) {
    return
  }

  try {
    const parsed = new URL(url, window.location.origin)
    if (
      parsed.origin === window.location.origin
      && parsed.pathname === '/payment/success-page'
    ) {
      router.visit(parsed.pathname + parsed.search)
      return
    }
  } catch {
    // Fall through to a full navigation.
  }

  window.location.href = url
}
