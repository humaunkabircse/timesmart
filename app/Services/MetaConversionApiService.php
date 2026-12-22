<?php

namespace App\Services;

use App\Models\Purchase;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MetaConversionApiService
{
    public function __construct(
        protected EcommercePurchasePayload $purchasePayload
    ) {
    }

    public function isConfigured(): bool
    {
        $pixelId = trim((string) SiteSetting::getValue('meta_pixel_id', ''));
        $token = $this->accessToken();

        return $pixelId !== '' && $token !== null && $token !== '';
    }

    public function accessToken(): ?string
    {
        $encrypted = SiteSetting::getValue('meta_capi_access_token');
        if (!$encrypted) {
            return null;
        }

        try {
            return decrypt($encrypted);
        } catch (\Throwable $e) {
            Log::warning('Meta CAPI token decrypt failed', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Send Purchase event. Returns true if request accepted or already sent.
     */
    public function sendPurchase(Purchase $purchase, array $context = []): bool
    {
        if (!$this->isConfigured()) {
            return false;
        }

        if ($purchase->meta_capi_purchase_sent_at) {
            return true;
        }

        $payload = $this->purchasePayload->build($purchase);
        if ($payload === null) {
            return false;
        }

        $pixelId = trim((string) SiteSetting::getValue('meta_pixel_id'));
        $token = $this->accessToken();
        $eventId = $payload['transaction_id'];

        $userData = [
            'client_ip_address' => $context['client_ip'] ?? null,
            'client_user_agent' => $context['user_agent'] ?? null,
        ];

        $email = $purchase->billing_email ?? null;
        $phone = $purchase->billing_phone ?? null;
        if ($email) {
            $userData['em'] = [$this->hashUserData($this->normalizeEmail($email))];
        }
        if ($phone) {
            $hashedPhone = $this->hashUserData($this->normalizePhone($phone));
            if ($hashedPhone) {
                $userData['ph'] = [$hashedPhone];
            }
        }

        $userData = array_filter($userData, fn ($v) => $v !== null && $v !== '' && $v !== []);

        $customData = [
            'currency' => $payload['currency'],
            'value' => $payload['value'],
            'order_id' => $payload['transaction_id'],
            'num_items' => array_sum(array_column($payload['items'], 'quantity')),
            'content_ids' => array_column($payload['items'], 'item_id'),
            'contents' => array_map(fn ($item) => [
                'id' => $item['item_id'],
                'quantity' => $item['quantity'],
                'item_price' => $item['price'],
            ], $payload['items']),
            'content_type' => 'product',
        ];

        $event = [
            'event_name' => 'Purchase',
            'event_time' => time(),
            'event_id' => $eventId,
            'action_source' => 'website',
            'user_data' => $userData,
            'custom_data' => $customData,
        ];

        if (!empty($context['event_source_url'])) {
            $event['event_source_url'] = $context['event_source_url'];
        }

        $body = [
            'data' => [$event],
            'access_token' => $token,
        ];

        $testCode = trim((string) SiteSetting::getValue('meta_capi_test_event_code', ''));
        if ($testCode !== '') {
            $body['test_event_code'] = $testCode;
        }

        try {
            $response = Http::asJson()
                ->timeout(15)
                ->post("https://graph.facebook.com/v21.0/{$pixelId}/events", $body);

            if (!$response->successful()) {
                Log::warning('Meta CAPI Purchase failed', [
                    'purchase_id' => $purchase->id,
                    'status' => $response->status(),
                    'body' => $response->json() ?? $response->body(),
                ]);
                return false;
            }

            $purchase->forceFill([
                'meta_capi_purchase_sent_at' => now(),
            ])->save();

            Log::info('Meta CAPI Purchase sent', [
                'purchase_id' => $purchase->id,
                'event_id' => $eventId,
            ]);

            return true;
        } catch (\Throwable $e) {
            Log::error('Meta CAPI Purchase exception', [
                'purchase_id' => $purchase->id,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    protected function normalizeEmail(string $email): string
    {
        return strtolower(trim($email));
    }

    protected function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';
        // Bangladesh mobiles often stored as 01XXXXXXXXX — add country code if missing
        if (strlen($digits) === 11 && str_starts_with($digits, '01')) {
            $digits = '88' . $digits;
        }
        return $digits;
    }

    protected function hashUserData(string $value): ?string
    {
        if ($value === '') {
            return null;
        }

        return hash('sha256', $value);
    }
}
