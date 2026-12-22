<?php

namespace App\Services;

use App\Models\Purchase;
use App\Models\SslcmzPayment;
use Illuminate\Support\Facades\Log;

class EcommercePurchasePayload
{
    public const CURRENCY = 'BDT';

    /**
     * Build a PII-free GA4/Meta purchase payload from a Purchase model.
     *
     * @return array<string, mixed>|null
     */
    public function build(Purchase $purchase): ?array
    {
        if (!$this->shouldTrackPurchase($purchase)) {
            $this->logSkipped($purchase, 'purchase_not_eligible', [
                'payment_method' => $purchase->payment_method,
                'payment_status' => $purchase->payment_status,
                'total' => $purchase->total,
            ]);

            return null;
        }

        $items = $this->buildItems($purchase);
        if ($items === []) {
            $this->logSkipped($purchase, 'no_items');

            return null;
        }

        $transactionId = $this->transactionId($purchase);
        $gatewayTranId = $this->gatewayTranId($purchase);

        return [
            'transaction_id' => $transactionId,
            'value' => round((float) $purchase->total, 2),
            'currency' => self::CURRENCY,
            'shipping' => round((float) ($purchase->courier_charge ?? 0), 2),
            'tax' => round((float) ($purchase->tax ?? 0), 2),
            'discount' => round((float) ($purchase->discount ?? 0), 2),
            'payment_type' => $purchase->payment_method,
            'payment_processing_fee' => round((float) ($purchase->payment_processing_fee ?? 0), 2),
            'gateway_tran_id' => $gatewayTranId,
            'items' => $items,
        ];
    }

    /**
     * Whether this purchase is eligible for a purchase conversion event.
     */
    public function shouldTrackPurchase(Purchase $purchase): bool
    {
        $method = $purchase->payment_method;

        // COD: order placed is the conversion (payment collected later)
        if ($method === 'cod') {
            return true;
        }

        // Free / completed online payments
        if (in_array($method, ['sslcommerz', 'split', 'card', 'manual'], true)) {
            return $purchase->payment_status === 'completed' || (float) $purchase->total <= 0;
        }

        // Fallback: completed payment status
        return $purchase->payment_status === 'completed';
    }

    public function transactionId(Purchase $purchase): string
    {
        if (!empty($purchase->invoice_number)) {
            return (string) $purchase->invoice_number;
        }

        return 'P' . $purchase->id;
    }

    protected function gatewayTranId(Purchase $purchase): ?string
    {
        if (!$purchase->id) {
            return null;
        }

        try {
            $payment = SslcmzPayment::where('purchase_id', $purchase->id)
                ->where('status', 'success')
                ->latest('id')
                ->first();

            if ($payment && !empty($payment->transaction_id)) {
                return (string) $payment->transaction_id;
            }
        } catch (\Throwable) {
            return null;
        }

        return null;
    }

    /**
     * @return list<array<string, mixed>>
     */
    protected function buildItems(Purchase $purchase): array
    {
        $rawItems = is_array($purchase->items) ? $purchase->items : [];
        $items = [];

        foreach (array_values($rawItems) as $index => $item) {
            if (!is_array($item)) {
                continue;
            }

            $id = $this->firstFilled($item, ['item_id', 'id', 'course_id', 'book_id', 'service_id']);
            $name = $this->firstFilled($item, ['item_title', 'name', 'title']);
            $price = (float) ($item['price'] ?? 0);

            // Skip only rows that carry no information at all.
            if ($id === null && $name === null && $price <= 0) {
                continue;
            }

            $type = (string) ($item['item_type'] ?? $item['type'] ?? $purchase->item_type ?? 'product');
            $metadata = is_array($item['metadata'] ?? null) ? $item['metadata'] : [];
            $variant = $this->resolveVariant($type, $metadata, $item);

            $items[] = [
                'item_id' => $id !== null ? (string) $id : $this->fallbackItemId($purchase, $index, $name),
                'item_name' => $name !== null ? (string) $name : $this->fallbackItemName($purchase),
                'item_category' => $type,
                'item_variant' => $variant,
                'price' => round($price, 2),
                'quantity' => max(1, (int) ($item['quantity'] ?? 1)),
            ];
        }

        // Fallback to relational purchase items if JSON empty
        if ($items === []) {
            $purchase->loadMissing('purchaseItems.book');
            foreach ($purchase->purchaseItems as $index => $pi) {
                $variant = null;
                if ($pi->book) {
                    $variant = trim(($pi->book->book_type ?? '') . ' ' . ($pi->book->book_version ?? ''));
                    $variant = $variant !== '' ? $variant : null;
                }

                $title = isset($pi->item_title) && trim((string) $pi->item_title) !== '' ? (string) $pi->item_title : null;

                $items[] = [
                    'item_id' => (string) ($pi->item_id ?? $pi->id ?? $this->fallbackItemId($purchase, (int) $index, $title)),
                    'item_name' => $title ?? $this->fallbackItemName($purchase),
                    'item_category' => (string) ($pi->item_type ?? 'product'),
                    'item_variant' => $variant,
                    'price' => round((float) ($pi->price ?? 0), 2),
                    'quantity' => max(1, (int) ($pi->quantity ?? 1)),
                ];
            }
        }

        // Last resort: one aggregate item so the purchase event (and its value) is never lost.
        if ($items === []) {
            $items[] = [
                'item_id' => $this->fallbackItemId($purchase, 0, null),
                'item_name' => $this->fallbackItemName($purchase),
                'item_category' => (string) ($purchase->item_type ?: 'order'),
                'item_variant' => null,
                'price' => round((float) ($purchase->subtotal ?: $purchase->total), 2),
                'quantity' => 1,
            ];
            $this->logSkipped($purchase, 'items_missing_used_aggregate_item');
        }

        return $items;
    }

    /**
     * First non-empty scalar value among the given keys.
     *
     * @param  array<string, mixed>  $item
     * @param  list<string>  $keys
     */
    protected function firstFilled(array $item, array $keys): string|int|float|null
    {
        foreach ($keys as $key) {
            if (!array_key_exists($key, $item) || !is_scalar($item[$key])) {
                continue;
            }
            if (trim((string) $item[$key]) === '') {
                continue;
            }

            return $item[$key];
        }

        return null;
    }

    protected function fallbackItemId(Purchase $purchase, int $index, ?string $name): string
    {
        if (!empty($purchase->item_id) && $index === 0) {
            return (string) $purchase->item_id;
        }

        return $this->transactionId($purchase) . '-' . ($index + 1);
    }

    protected function fallbackItemName(Purchase $purchase): string
    {
        $title = trim((string) ($purchase->item_title ?? ''));

        return $title !== '' ? $title : 'Order';
    }

    /**
     * Record why no (or a degraded) purchase payload was produced so it can be investigated.
     *
     * @param  array<string, mixed>  $context
     */
    protected function logSkipped(Purchase $purchase, string $reason, array $context = []): void
    {
        try {
            Log::warning('Ecommerce purchase payload: ' . $reason, array_merge([
                'purchase_id' => $purchase->id,
                'invoice_number' => $purchase->invoice_number,
            ], $context));
        } catch (\Throwable) {
            // Logging must never break the success page.
        }
    }

    protected function resolveVariant(string $type, array $metadata, array $item): ?string
    {
        $parts = array_filter([
            $metadata['book_type'] ?? null,
            $metadata['version'] ?? $metadata['version_type'] ?? $metadata['book_version'] ?? null,
            $metadata['subject_name'] ?? null,
            $item['details']['version'] ?? null,
            $item['details']['subject'] ?? null,
        ]);

        if ($parts === []) {
            return null;
        }

        return implode(' / ', array_map('strval', $parts));
    }

    /**
     * Keys that must never appear in browser analytics payloads.
     *
     * @return list<string>
     */
    public static function forbiddenPiiKeys(): array
    {
        return [
            'billing_name',
            'billing_phone',
            'billing_email',
            'billing_street',
            'billing_company',
            'billing_post',
            'billing_division_id',
            'billing_district_id',
            'billing_thana_id',
            'email',
            'phone',
            'name',
            'address',
            'customer',
            'user_email',
            'user_phone',
        ];
    }
}
