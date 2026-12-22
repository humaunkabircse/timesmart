<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\SiteSetting;
use App\Models\PurchaseSms;
use App\Support\HandnotePurchase;

class SmsService
{
    public const TEMPLATE_REGISTRATION = 'sms_template_registration';
    public const TEMPLATE_PASSWORD_RESET = 'sms_template_password_reset';
    public const TEMPLATE_ADMIN_PASSWORD = 'sms_template_admin_password';
    public const TEMPLATE_ORDER = 'sms_template_order';
    public const TEMPLATE_COURSE = 'sms_template_course';
    public const TEMPLATE_SOFT_DOWNLOADABLE = 'sms_template_soft_downloadable';
    public const TEMPLATE_SOFT_NON_DOWNLOADABLE = 'sms_template_soft_non_downloadable';
    public const TEMPLATE_PRINT = 'sms_template_print';
    public const TEMPLATE_VIDEO = 'sms_template_video';

    public const KIND_COURSE = 'course';
    public const KIND_SOFT_DOWNLOADABLE = 'soft_downloadable';
    public const KIND_SOFT_NON_DOWNLOADABLE = 'soft_non_downloadable';
    public const KIND_PRINT = 'print';
    public const KIND_VIDEO = 'video';

    public const DEFAULT_CELL = '01834697815';
    public const DEFAULT_WEBSITE = 'timesmart.com.bd';

    /**
     * Default SMS templates (match previous hardcoded copy).
     *
     * @return array<string, string>
     */
    public static function defaultTemplates(): array
    {
        $orderWithItems = "Timesmart Publication\nDear Sir,\nOrder is successful.\nItems: {items_short}\n{payment_line}\nID: {id}\nPassword: {password}\nCell: {cell}\nVisit: {website}";
        $printWithItems = "Timesmart Publication\nDear Sir,\nOrder is successful.\nItems: {items_short}\n{payment_line}\nCell: {cell}\nVisit: {website}";
        $videoWithLink = "Timesmart Publication\nDear Sir,\nOrder is successful.\nItems: {items_short}\nLink: {video_link}\n{payment_line}\nID: {id}\nPassword: {password}\nCell: {cell}\nVisit: {website}";

        return [
            self::TEMPLATE_REGISTRATION =>
                "TimeSmart Publication,course: N/A amount: N/A id: N/A password: {password}\nvisit: {website}, contact: {cell}",

            self::TEMPLATE_PASSWORD_RESET =>
                "TimeSmart Publication\nPassword reset OTP: {otp}.\nDon't share OTP with others.\nVisit: {website}\nContact: {cell}",

            self::TEMPLATE_ADMIN_PASSWORD =>
                "TimeSmart Publication,\nNew password set.\nID: {id}\nPassword: {password}\nCell: {cell}\nVisit: {website}",

            self::TEMPLATE_ORDER =>
                "Timesmart Publication\nDear Sir,\nOrder is successful.\nItems: {items_short}\n{payment_line}\nID: {id}\nPassword: {password}\nCell: {cell}\nVisit: {website}",

            self::TEMPLATE_COURSE => $orderWithItems,
            self::TEMPLATE_SOFT_DOWNLOADABLE => $orderWithItems,
            self::TEMPLATE_SOFT_NON_DOWNLOADABLE => $orderWithItems,
            self::TEMPLATE_PRINT => $printWithItems,
            self::TEMPLATE_VIDEO => $videoWithLink,
        ];
    }

    /**
     * Map product kind → template setting key.
     *
     * @return array<string, string>
     */
    public static function productTemplateKeys(): array
    {
        return [
            self::KIND_COURSE => self::TEMPLATE_COURSE,
            self::KIND_SOFT_DOWNLOADABLE => self::TEMPLATE_SOFT_DOWNLOADABLE,
            self::KIND_SOFT_NON_DOWNLOADABLE => self::TEMPLATE_SOFT_NON_DOWNLOADABLE,
            self::KIND_PRINT => self::TEMPLATE_PRINT,
            self::KIND_VIDEO => self::TEMPLATE_VIDEO,
        ];
    }

    /**
     * Get a template by key, falling back to the built-in default.
     */
    public static function getTemplate(string $key): string
    {
        $defaults = self::defaultTemplates();
        $default = $defaults[$key] ?? '';
        $value = SiteSetting::getValue($key, $default);

        return ($value !== null && $value !== '') ? $value : $default;
    }

    /**
     * Replace {placeholders} and clean empty / label-only lines.
     *
     * @param  array<string, string|int|float|null>  $vars
     */
    public static function renderTemplate(string $template, array $vars): string
    {
        $normalized = [];
        foreach ($vars as $key => $value) {
            $normalized[$key] = $value === null ? '' : (string) $value;
        }

        $message = $template;
        foreach ($normalized as $key => $value) {
            $message = str_replace('{' . $key . '}', $value, $message);
        }

        // Remove any leftover unknown placeholders
        $message = preg_replace('/\{[a-z0-9_]+\}/i', '', $message) ?? $message;

        $lines = preg_split('/\r\n|\r|\n/', $message) ?: [];
        $cleaned = [];

        foreach ($lines as $line) {
            $trimmed = trim($line);

            if ($trimmed === '') {
                continue;
            }

            // Drop label-only lines like "ID: " / "Password: " / "COD Due: "
            if (preg_match('/^[^:]+:\s*$/', $trimmed)) {
                continue;
            }

            $cleaned[] = $trimmed;
        }

        return implode("\n", $cleaned);
    }

    /**
     * Load a template, render it, and send.
     *
     * @param  array<string, string|int|float|null>  $vars
     */
    public static function sendFromTemplate(string $phone, string $templateKey, array $vars = []): bool
    {
        $vars = array_merge([
            'cell' => self::DEFAULT_CELL,
            'website' => self::DEFAULT_WEBSITE,
        ], $vars);

        $message = self::renderTemplate(self::getTemplate($templateKey), $vars);

        return self::send($phone, $message);
    }

    /**
     * Send SMS to a phone number
     *
     * @param string $phone
     * @param string $message
     * @return bool
     */
    public static function send(string $phone, string $message): bool
    {
        try {
            // Check if SMS is enabled - get value first to avoid multiple calls
            $smsEnabledValue = SiteSetting::getValue('sms_enabled', '0');
            $isEnabled = $smsEnabledValue == '1';

            if (!$isEnabled) {
                // Log the SMS for development/testing with detailed information
                // This ensures SMS is always logged when notifications are disabled
                Log::info('SMS (Notifications Disabled - Logging Only)', [
                    'phone' => $phone,
                    'message' => $message,
                    'message_length' => mb_strlen($message),
                    'sms_enabled_setting' => $smsEnabledValue,
                    'timestamp' => now()->toDateTimeString(),
                ]);
                return true; // Return true so registration doesn't fail
            }

            // Get SMS gateway configuration
            $gateway = SiteSetting::getValue('sms_gateway', 'log'); // Options: log, twilio, nexmo, custom

            switch ($gateway) {
                case 'log':
                    // Just log the SMS (for development)
                    Log::info('SMS: To: ' . $phone . ' | Message: ' . $message);
                    return true;

                case 'twilio':
                    return self::sendViaTwilio($phone, $message);

                case 'nexmo':
                    return self::sendViaNexmo($phone, $message);

                case 'custom':
                    return self::sendViaCustom($phone, $message);

                default:
                    // Default to logging
                    Log::info('SMS: To: ' . $phone . ' | Message: ' . $message);
                    return true;
            }
        } catch (\Exception $e) {
            Log::error('Failed to send SMS: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send SMS via Twilio
     */
    private static function sendViaTwilio(string $phone, string $message): bool
    {
        $accountSid = SiteSetting::getValue('twilio_account_sid');
        $authToken = SiteSetting::getValue('twilio_auth_token');
        $fromNumber = SiteSetting::getValue('twilio_from_number');

        if (empty($accountSid) || empty($authToken) || empty($fromNumber)) {
            Log::warning('Twilio credentials not configured');
            return false;
        }

        try {
            $response = Http::timeout(10)->asForm()->withBasicAuth($accountSid, $authToken)
                ->post("https://api.twilio.com/2010-04-01/Accounts/{$accountSid}/Messages.json", [
                    'From' => $fromNumber,
                    'To' => $phone,
                    'Body' => $message,
                ]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Twilio SMS error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send SMS via Nexmo/Vonage
     */
    private static function sendViaNexmo(string $phone, string $message): bool
    {
        $apiKey = SiteSetting::getValue('nexmo_api_key');
        $apiSecret = SiteSetting::getValue('nexmo_api_secret');
        $fromNumber = SiteSetting::getValue('nexmo_from_number');

        if (empty($apiKey) || empty($apiSecret) || empty($fromNumber)) {
            Log::warning('Nexmo credentials not configured');
            return false;
        }

        try {
            $response = Http::timeout(10)->post('https://rest.nexmo.com/sms/json', [
                'api_key' => $apiKey,
                'api_secret' => $apiSecret,
                'from' => $fromNumber,
                'to' => $phone,
                'text' => $message,
            ]);

            $result = $response->json();
            return isset($result['messages'][0]['status']) && $result['messages'][0]['status'] == '0';
        } catch (\Exception $e) {
            Log::error('Nexmo SMS error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Classify purchase JSON line items into product-kind buckets.
     *
     * @param  array<int, array<string, mixed>>  $items
     * @return array<string, array<int, array<string, mixed>>>
     */
    public static function classifyPurchaseItems(array $items): array
    {
        $buckets = [
            self::KIND_COURSE => [],
            self::KIND_SOFT_DOWNLOADABLE => [],
            self::KIND_SOFT_NON_DOWNLOADABLE => [],
            self::KIND_PRINT => [],
            self::KIND_VIDEO => [],
        ];

        foreach ($items as $item) {
            if (!is_array($item)) {
                continue;
            }

            $itemType = $item['type'] ?? $item['item_type'] ?? '';

            if ($itemType === 'course') {
                $buckets[self::KIND_COURSE][] = $item;
                continue;
            }

            if (in_array($itemType, ['video-lecture-version', 'video_lecture'], true)) {
                $buckets[self::KIND_VIDEO][] = $item;
                continue;
            }

            $isHandnote = in_array($itemType, ['handnote-book', 'handnote', 'soft-copy-handnote', 'print-copy-handnote'], true)
                || (is_string($itemType) && str_contains($itemType, 'handnote'));

            if (!$isHandnote) {
                continue;
            }

            $metadata = $item['metadata'] ?? [];
            $bookType = $metadata['book_type'] ?? null;

            if (!$bookType) {
                if ($itemType === 'print-copy-handnote') {
                    $bookType = 'print_copy';
                } elseif ($itemType === 'soft-copy-handnote' || HandnotePurchase::isSoftCopyItem($item)) {
                    $bookType = 'soft_copy';
                } else {
                    // Match previous SMS branching: missing book_type treated as soft copy
                    $bookType = 'soft_copy';
                }
            }

            if ($bookType === 'print_copy') {
                $buckets[self::KIND_PRINT][] = $item;
                continue;
            }

            // Already classified as soft; check live version flag directly
            // (isDownloadableForItem also requires isSoftCopyItem, which is stricter).
            $version = HandnotePurchase::resolveVersionFromItem($item);
            $isDownloadable = (bool) ($version?->is_downloadable ?? false);

            if ($isDownloadable) {
                $buckets[self::KIND_SOFT_DOWNLOADABLE][] = $item;
            } else {
                $buckets[self::KIND_SOFT_NON_DOWNLOADABLE][] = $item;
            }
        }

        return array_filter($buckets, fn (array $bucket) => count($bucket) > 0);
    }

    /**
     * Build courier-slip style short labels for SMS ({items_short}).
     *
     * @param  array<int, array<string, mixed>>  $items
     */
    public static function buildItemsShort(array $items): string
    {
        $labels = [];

        foreach ($items as $item) {
            if (!is_array($item)) {
                continue;
            }

            $metadata = $item['metadata'] ?? [];
            $itemType = $item['type'] ?? $item['item_type'] ?? '';

            $title = $item['name']
                ?? $item['item_title']
                ?? $item['title']
                ?? ($metadata['book_name'] ?? null)
                ?? ($metadata['handnote_title'] ?? null)
                ?? ($metadata['video_lecture_title'] ?? null)
                ?? ($metadata['subject_name'] ?? null)
                ?? '';

            $title = is_string($title) ? trim($title) : '';
            if ($title === '') {
                continue;
            }

            $short = function_exists('generateSubjectShortName')
                ? generateSubjectShortName($title)
                : $title;

            $version = $metadata['book_version']
                ?? $metadata['version']
                ?? $metadata['version_type']
                ?? null;

            if (is_string($version) && trim($version) !== '') {
                $short .= ' (' . strtolower(trim($version)) . ')';
            } elseif ($itemType === 'course') {
                // no version suffix
            }

            $qty = (int) ($item['quantity'] ?? 1);
            if ($qty > 1) {
                $short .= ' * ' . $qty;
            }

            $labels[] = $short;
        }

        return implode(', ', array_values(array_unique($labels)));
    }

    /**
     * Collect Drive / video links from purchase line items for SMS ({video_link}).
     *
     * Prefers snapshotted metadata.drive_link from purchase time.
     *
     * @param  array<int, array<string, mixed>>  $items
     */
    public static function buildVideoLinks(array $items): string
    {
        $links = [];

        foreach ($items as $item) {
            if (!is_array($item)) {
                continue;
            }

            $metadata = $item['metadata'] ?? [];
            $link = $metadata['drive_link']
                ?? $metadata['video_link']
                ?? $item['drive_link']
                ?? $item['video_link']
                ?? null;

            if (!is_string($link)) {
                continue;
            }

            $link = trim($link);
            if ($link === '') {
                continue;
            }

            $links[] = $link;
        }

        return implode("\n", array_values(array_unique($links)));
    }

    /**
     * Format and send order confirmation SMS from a specific admin-editable template.
     *
     * @param  array<string, string|int|float|null>  $extraVars
     */
    public static function sendOrderSmsFromTemplate(
        string $templateKey,
        string $phone,
        float $amount,
        string $paymentMethod,
        ?string $mobile = null,
        ?string $password = null,
        ?float $codDueAmount = null,
        ?int $purchaseId = null,
        ?string $name = null,
        array $extraVars = []
    ): bool {
        $formattedAmount = number_format(round((float) $amount, 0), 0);

        $paymentMethodLower = strtolower($paymentMethod);
        $isSplitPayment = $paymentMethodLower === 'split';

        if ($paymentMethodLower === 'cod') {
            $mode = 'COD';
        } elseif ($paymentMethodLower === 'manual') {
            $mode = 'Manual';
        } else {
            $mode = 'Online';
        }

        $formattedCodDue = '';
        if ($isSplitPayment && $codDueAmount !== null && $codDueAmount > 0) {
            $formattedCodDue = number_format(round((float) $codDueAmount, 0), 0);
            $paymentLine = "Mode: {$mode}; Paid: {$formattedAmount}\nCOD Due: {$formattedCodDue}";
        } else {
            $paymentLine = "Mode: {$mode}; Amount: {$formattedAmount}";
        }

        $id = ($mobile && $password) ? $mobile : '';
        $smsPassword = ($mobile && $password) ? $password : '';

        $vars = array_merge([
            'payment_line' => $paymentLine,
            'mode' => $mode,
            'amount' => $formattedAmount,
            'cod_due' => $formattedCodDue,
            'id' => $id,
            'password' => $smsPassword,
            'name' => $name ?? '',
            'items_short' => '',
            'items_count' => '0',
            'video_link' => '',
            'drive_link' => '',
            'cell' => self::DEFAULT_CELL,
            'website' => self::DEFAULT_WEBSITE,
        ], $extraVars);

        $message = self::renderTemplate(self::getTemplate($templateKey), $vars);

        if ($purchaseId && $name) {
            try {
                PurchaseSms::create([
                    'purchase_id' => $purchaseId,
                    'name' => $name,
                    'mobile_number' => $phone,
                    'sms' => $message,
                ]);
            } catch (\Exception $e) {
                Log::error('Failed to save purchase SMS record: ' . $e->getMessage(), [
                    'purchase_id' => $purchaseId,
                    'name' => $name,
                    'phone' => $phone,
                    'template' => $templateKey,
                ]);
            }
        }

        try {
            return self::send($phone, $message);
        } catch (\Exception $e) {
            Log::error('Error sending order SMS (after saving): ' . $e->getMessage(), [
                'purchase_id' => $purchaseId,
                'phone' => $phone,
                'template' => $templateKey,
            ]);
            return false;
        }
    }

    /**
     * Format and send order confirmation SMS from the fallback order template.
     *
     * @param string $phone
     * @param float $amount
     * @param string $paymentMethod 'cod', 'online', 'split', etc.
     * @param string|null $mobile Mobile number (ID) - only if soft copy handnote and course purchase
     * @param string|null $password Password - only if soft copy handnote and course purchase
     * @param float|null $codDueAmount COD due amount (for split payments)
     * @param int|null $purchaseId Purchase ID to save SMS record
     * @param string|null $name Person's name to save with SMS record
     * @param  array<string, string|int|float|null>  $extraVars
     * @return bool
     */
    public static function sendOrderSms(
        string $phone,
        float $amount,
        string $paymentMethod,
        ?string $mobile = null,
        ?string $password = null,
        ?float $codDueAmount = null,
        ?int $purchaseId = null,
        ?string $name = null,
        array $extraVars = []
    ): bool {
        return self::sendOrderSmsFromTemplate(
            self::TEMPLATE_ORDER,
            $phone,
            $amount,
            $paymentMethod,
            $mobile,
            $password,
            $codDueAmount,
            $purchaseId,
            $name,
            $extraVars
        );
    }

    /**
     * Send SMS via Custom API
     */
    private static function sendViaCustom(string $phone, string $message): bool
    {
        $apiKey = SiteSetting::getValue('sms_api_key');
        $apiUrl = SiteSetting::getValue('sms_api_url', 'http://45.120.38.242/api/sendsms');
        $senderId = SiteSetting::getValue('sms_sender_id');
        $smsType = SiteSetting::getValue('sms_type', 'text');

        if (empty($apiKey) || empty($senderId)) {
            Log::warning('Custom SMS credentials not configured');
            return false;
        }

        // Ensure phone number has country code (88)
        if (!str_starts_with($phone, '88')) {
            $phone = '88' . $phone;
        }

        try {
            $data = [
                'api_key' => $apiKey,
                'type' => $smsType,
                'phone' => $phone,
                'senderid' => $senderId,
                'message' => $message,
            ];

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $apiUrl);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10); // 10 seconds timeout
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode >= 200 && $httpCode < 300) {
                Log::info('Custom SMS sent successfully', [
                    'phone' => $phone,
                    'response' => $response,
                ]);
                return true;
            } else {
                Log::warning('Custom SMS failed', [
                    'phone' => $phone,
                    'http_code' => $httpCode,
                    'response' => $response,
                ]);
                return false;
            }
        } catch (\Exception $e) {
            Log::error('Custom SMS error: ' . $e->getMessage());
            return false;
        }
    }
}
