<?php

namespace App\Support;

use App\Jobs\SendMetaPurchaseEvent;
use App\Models\Purchase;
use App\Services\EcommercePurchasePayload;
use App\Services\MetaConversionApiService;
use Illuminate\Http\Request;

class PurchaseAnalytics
{
    public static function dispatchMetaCapi(Purchase $purchase, ?Request $request = null): void
    {
        $meta = app(MetaConversionApiService::class);
        $payloadBuilder = app(EcommercePurchasePayload::class);

        if (!$meta->isConfigured()) {
            return;
        }

        if (!$payloadBuilder->shouldTrackPurchase($purchase)) {
            return;
        }

        if ($purchase->meta_capi_purchase_sent_at) {
            return;
        }

        $context = [
            'client_ip' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
            'event_source_url' => $request
                ? url()->route('payment.success-page', ['purchase_id' => $purchase->id])
                : route('payment.success-page', ['purchase_id' => $purchase->id]),
        ];

        SendMetaPurchaseEvent::dispatch($purchase->id, $context);
    }
}
