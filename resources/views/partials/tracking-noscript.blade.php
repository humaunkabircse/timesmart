@php
    try {
        $gtmContainerId = \App\Models\SiteSetting::getValue('gtm_container_id');
    } catch (\Throwable $e) {
        $gtmContainerId = '';
    }
    $gtmContainerId = is_string($gtmContainerId) ? trim($gtmContainerId) : '';
@endphp
@if($gtmContainerId !== '' && preg_match('/^GTM-[A-Z0-9]+$/i', $gtmContainerId))
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ urlencode($gtmContainerId) }}"
height="0" width="0" style="display:none;visibility:hidden" title="gtm"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
@endif
