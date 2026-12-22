{{--
  Public storefront tracking only. Do not include on admin layouts.
  Expects optional: $gtmContainerId, $metaPixelId (or reads from SiteSetting).
  Optional: $skipInitialPageView (true on the Inertia root; the SPA pushes page_view_initial itself
  after mount so document.title is final).
--}}
@php
    // Never let a settings/DB failure break a public page (404, auth pages, etc.).
    try {
        $gtmContainerId = $gtmContainerId ?? \App\Models\SiteSetting::getValue('gtm_container_id');
        $metaPixelId = $metaPixelId ?? \App\Models\SiteSetting::getValue('meta_pixel_id');
    } catch (\Throwable $e) {
        $gtmContainerId = $gtmContainerId ?? '';
        $metaPixelId = $metaPixelId ?? '';
    }
    $gtmContainerId = is_string($gtmContainerId) ? trim($gtmContainerId) : '';
    $metaPixelId = is_string($metaPixelId) ? trim($metaPixelId) : '';
    $skipInitialPageView = (bool) ($skipInitialPageView ?? false);
@endphp

<script>
    window.dataLayer = window.dataLayer || [];

    // Optional debugging: run localStorage.setItem('tracking_debug', '1') in the console,
    // then reload to log every dataLayer push.
    (function () {
        try {
            if (window.localStorage.getItem('tracking_debug') !== '1' || window.dataLayer.__trackingDebug) return;
            var originalPush = window.dataLayer.push;
            window.dataLayer.__trackingDebug = true;
            window.dataLayer.push = function () {
                for (var i = 0; i < arguments.length; i++) {
                    try { console.debug('[dataLayer.push]', JSON.parse(JSON.stringify(arguments[i]))); } catch (e) {}
                }
                return originalPush.apply(window.dataLayer, arguments);
            };
        } catch (e) {}
    })();
</script>

@if(!$skipInitialPageView)
<script>
    // Non-Inertia pages: report the first page view under a distinct event name so it can
    // never double count with GTM's built-in All Pages trigger.
    window.addEventListener('load', function () {
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({
            event: 'page_view_initial',
            page_path: window.location.pathname + window.location.search,
            page_title: document.title
        });
    });
</script>
@endif

@if($gtmContainerId !== '' && preg_match('/^GTM-[A-Z0-9]+$/i', $gtmContainerId))
<!-- Google Tag Manager -->
<script>
(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer',@json($gtmContainerId));
</script>
<!-- End Google Tag Manager -->
@endif

@if($metaPixelId !== '' && preg_match('/^\d{5,20}$/', $metaPixelId))
<!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', @json($metaPixelId));
fbq('track', 'PageView');
</script>
<noscript>
    <img height="1" width="1" style="display:none"
         src="https://www.facebook.com/tr?id={{ urlencode($metaPixelId) }}&ev=PageView&noscript=1"
         alt="" />
</noscript>
<!-- End Meta Pixel Code -->
@endif
