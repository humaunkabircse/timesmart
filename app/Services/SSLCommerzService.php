<?php
namespace App\Services;

use App\Models\Purchase;
use App\Models\SslcmzPayment;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SSLCommerzService
{
    /**
     * Initialize payment with SSLCommerz
     * 
     * @param Purchase $purchase The purchase to process payment for
     * @param User|null $user The user making the payment
     * @param float|null $customAmount Optional custom amount (for split payments)
     * @return array
     */
    public function initializePayment(Purchase $purchase, ?User $user = null, ?float $customAmount = null): array
    {
        // Check if SSLCommerz is enabled
        $isEnabled = SiteSetting::getValue('sslcommerz_is_enabled', '0') == '1';
        if (! $isEnabled) {
            return [
                'success' => false,
                'message' => 'Payment gateway is currently disabled. Please contact administrator.',
            ];
        }

        // Get SSLCommerz configuration
        $storeId       = trim(SiteSetting::getValue('sslcommerz_store_id'));
        $storePassword = trim(SiteSetting::getValue('sslcommerz_store_password'));
        $isSandbox     = SiteSetting::getValue('sslcommerz_sandbox_mode', '1') == '1';
        $currency      = SiteSetting::getValue('sslcommerz_currency', 'BDT');

        // Validate required settings
        if (empty($storeId) || empty($storePassword)) {
            return [
                'success' => false,
                'message' => 'Payment gateway configuration is incomplete. Please contact administrator.',
            ];
        }

        // Detect if store ID suggests production (contains 'live' or 'prod')
        $storeIdLower = strtolower($storeId);
        $suggestsProduction = (strpos($storeIdLower, 'live') !== false || 
                               strpos($storeIdLower, 'prod') !== false ||
                               strpos($storeIdLower, 'production') !== false);
        
        // Warn if sandbox mode doesn't match store ID
        if ($suggestsProduction && $isSandbox) {
            Log::warning('SSLCommerz: Store ID suggests production but sandbox mode is enabled', [
                'store_id' => substr($storeId, 0, 10) . '...',
                'is_sandbox' => $isSandbox,
            ]);
        } elseif (!$suggestsProduction && !$isSandbox) {
            Log::warning('SSLCommerz: Store ID suggests sandbox but production mode is enabled', [
                'store_id' => substr($storeId, 0, 10) . '...',
                'is_sandbox' => $isSandbox,
            ]);
        }

        $apiUrl = $isSandbox
            ? 'https://sandbox.sslcommerz.com/gwprocess/v4/api.php'
            : 'https://securepay.sslcommerz.com/gwprocess/v4/api.php';
        
        // Log configuration check
        Log::info('SSLCommerz Configuration', [
            'store_id_length' => strlen($storeId),
            'store_id_preview' => substr($storeId, 0, 8) . '...',
            'store_password_set' => !empty($storePassword),
            'store_password_length' => strlen($storePassword),
            'is_sandbox' => $isSandbox,
            'suggests_production' => $suggestsProduction,
            'currency' => $currency,
            'api_url' => $apiUrl,
        ]);

        // Validate purchase has invoice number
        if (empty($purchase->invoice_number)) {
            Log::error('SSLCommerz: Missing invoice number', ['purchase_id' => $purchase->id]);
            return [
                'success' => false,
                'message' => 'Purchase invoice number is missing. Please contact support.',
            ];
        }

        // Validate and format transaction ID
        // SSLCommerz v4 requirements:
        // - Max 30 characters (or fewer, older versions enforced 25)
        // - Alphanumeric only (A-Z, a-z, 0-9) - NO special characters (#, $, @, spaces, hyphens, etc.)
        // - Must be sent as string
        // - Must be unique
        
        // Generate transaction ID with shorter default length, extend only if duplicate found
        // Default format: P + Purchase ID + Timestamp + Short Random (approx 20-25 chars)
        
        $purchaseId = (string) $purchase->id;
        $timestamp = (string) time(); // Unix timestamp (10 digits)
        $baseRandom = strtoupper(substr(md5($purchase->id . microtime(true) . uniqid('', true)), 0, 6)); // 6 alphanumeric chars for base
        
        // Generate base transaction ID (shorter, around 20-25 chars)
        // Format: P + Purchase ID (padded to 6) + Timestamp (10) + Random (6) = ~23 chars
        $purchaseIdPadded = str_pad($purchaseId, 6, '0', STR_PAD_LEFT);
        if (strlen($purchaseIdPadded) > 6) {
            $purchaseIdPadded = substr($purchaseIdPadded, -6);
        }
        
        $tranId = 'P' . $purchaseIdPadded . $timestamp . $baseRandom;
        $tranId = preg_replace('/[^A-Za-z0-9]/', '', $tranId); // Remove any non-alphanumeric
        
        // Check for duplicates and extend if needed (max 30 chars)
        $maxAttempts = 5;
        $attempt = 0;
        $maxLength = 30;
        
        while ($attempt < $maxAttempts) {
            // Check if this transaction ID was already used
            // We check by looking for purchases with this invoice_number that were sent to SSLCommerz
            $existingPurchase = \App\Models\Purchase::where('invoice_number', $tranId)
                ->where('payment_method', 'sslcommerz')
                ->where('id', '!=', $purchase->id) // Exclude current purchase
                ->exists();
            
            if (!$existingPurchase) {
                // Transaction ID is unique, break the loop
                break;
            }
            
            // Duplicate found, extend with more random characters (but stay under 30 chars)
            $currentLength = strlen($tranId);
            $availableSpace = $maxLength - $currentLength;
            
            if ($availableSpace > 0) {
                // Add more random characters
                $additionalRandom = strtoupper(substr(md5(uniqid('', true) . microtime(true)), 0, min($availableSpace, 7)));
                $tranId = $tranId . $additionalRandom;
                $tranId = preg_replace('/[^A-Za-z0-9]/', '', $tranId);
                $tranId = substr($tranId, 0, $maxLength); // Ensure it doesn't exceed max
            } else {
                // Already at max length, regenerate with different random part
                $newRandom = strtoupper(substr(md5(uniqid('', true) . microtime(true)), 0, 6));
                $tranId = 'P' . $purchaseIdPadded . $timestamp . $newRandom;
                $tranId = preg_replace('/[^A-Za-z0-9]/', '', $tranId);
                $tranId = substr($tranId, 0, $maxLength);
            }
            
            $attempt++;
        }
        
        // Final validation: ensure it's alphanumeric and within length limit
        $tranId = preg_replace('/[^A-Za-z0-9]/', '', $tranId);
        $tranId = substr($tranId, 0, $maxLength);
        
        // Ensure minimum length
        if (empty($tranId) || strlen($tranId) < 10) {
            // Fallback: generate with minimum required length
            $tranId = 'P' . str_pad($purchase->id, 6, '0', STR_PAD_LEFT) . time() . strtoupper(substr(uniqid('', true), -6));
            $tranId = preg_replace('/[^A-Za-z0-9]/', '', $tranId);
            $tranId = substr($tranId, 0, $maxLength);
        }
        
        // Ensure it's exactly alphanumeric
        if (!ctype_alnum($tranId)) {
            // Last resort: generate completely clean alphanumeric ID
            $tranId = 'P' . str_pad($purchase->id, 6, '0', STR_PAD_LEFT) . time() . strtoupper(substr(md5(uniqid('', true)), 0, 6));
            $tranId = preg_replace('/[^A-Za-z0-9]/', '', $tranId);
            $tranId = substr($tranId, 0, $maxLength);
        }
        
        // Convert to string explicitly
        $tranId = (string) $tranId;
        
        // Note: We keep invoice_number short and readable
        // Transaction ID is stored in sslcmz_payments table for tracking
        // We can find purchases by transaction ID using the findPurchaseByTransactionId helper
        
        // Log transaction ID generation for debugging
        Log::info('SSLCommerz Transaction ID Generated', [
            'purchase_id' => $purchase->id,
            'original_invoice_number' => $purchase->invoice_number,
            'generated_tran_id' => $tranId,
            'tran_id_length' => strlen($tranId),
            'tran_id_type' => gettype($tranId),
            'is_alphanumeric_only' => ctype_alnum($tranId),
            'matches_pattern' => preg_match('/^[A-Za-z0-9]{1,30}$/', $tranId) === 1,
            'has_no_special_chars' => !preg_match('/[^A-Za-z0-9]/', $tranId),
            'duplicate_check_attempts' => $attempt,
        ]);

        // Validate total amount
        if ($purchase->total <= 0) {
            Log::error('SSLCommerz: Invalid total amount', [
                'purchase_id' => $purchase->id,
                'total' => $purchase->total,
            ]);
            return [
                'success' => false,
                'message' => 'Invalid order total. Please contact support.',
            ];
        }

        // Get customer information from user or purchase billing details
        $customerName = $user ? $user->name : ($purchase->billing_name ?? 'Customer');
        $customerEmail = $user ? $user->email : ($purchase->billing_email ?? 'customer@example.com');
        $customerPhone = $user ? ($user->phone ?? '01700000000') : ($purchase->billing_phone ?? '01700000000');
        $customerAddress = $purchase->billing_street ?? 'Address';
        $customerCity = $purchase->billingDistrict?->name ?? 'Dhaka';
        $customerState = $purchase->billingDivision?->name ?? 'Dhaka';
        $customerPostcode = $purchase->billing_post ?? '1000';
        $customerCountry = $purchase->billing_country ?? 'Bangladesh';

        // Validate and sanitize customer data
        $customerName = substr(trim($customerName), 0, 50);
        if (empty($customerName)) {
            $customerName = 'Customer';
        }
        
        // Validate email - SSLCommerz requires valid email
        $customerEmail = filter_var($customerEmail, FILTER_VALIDATE_EMAIL) ? $customerEmail : null;
        if (empty($customerEmail)) {
            // Generate a valid email if none provided
            $customerEmail = 'customer' . $purchase->id . '@timesmart.com.bd';
        }
        
        // Validate phone - must be 11 digits starting with 01 for Bangladesh
        $customerPhone = preg_replace('/[^0-9]/', '', $customerPhone);
        // Remove leading + if present
        $customerPhone = ltrim($customerPhone, '+');
        // Ensure it's a valid Bangladesh mobile number (11 digits starting with 01)
        if (empty($customerPhone) || !preg_match('/^01[3-9]\d{8}$/', $customerPhone)) {
            // If invalid, try to fix common issues
            if (strlen($customerPhone) == 13 && substr($customerPhone, 0, 3) === '880') {
                // Remove country code
                $customerPhone = substr($customerPhone, 3);
            } elseif (strlen($customerPhone) == 10 && substr($customerPhone, 0, 1) === '1') {
                // Add leading 0
                $customerPhone = '0' . $customerPhone;
            }
            
            // Final validation
            if (empty($customerPhone) || !preg_match('/^01[3-9]\d{8}$/', $customerPhone)) {
                Log::warning('SSLCommerz: Invalid phone number, using default', [
                    'original_phone' => $user ? $user->phone : $purchase->billing_phone,
                    'purchase_id' => $purchase->id,
                ]);
                $customerPhone = '01700000000';
            }
        }
        
        $customerAddress = substr(trim($customerAddress), 0, 200);
        if (empty($customerAddress)) {
            $customerAddress = 'Address not provided';
        }
        
        $customerCity = substr(trim($customerCity), 0, 50);
        if (empty($customerCity)) {
            $customerCity = 'Dhaka';
        }
        
        $customerState = substr(trim($customerState), 0, 50);
        if (empty($customerState)) {
            $customerState = 'Dhaka';
        }
        
        $customerPostcode = substr(trim($customerPostcode), 0, 20);
        if (empty($customerPostcode)) {
            $customerPostcode = '1000';
        }
        
        $customerCountry = substr(trim($customerCountry), 0, 50);
        if (empty($customerCountry)) {
            $customerCountry = 'Bangladesh';
        }

        // Validate URLs are absolute (SSLCommerz requires absolute URLs)
        $successUrl = route('payment.success');
        $failUrl = route('payment.fail');
        $cancelUrl = route('payment.cancel');
        $ipnUrl = route('payment.ipn');
        
        // Ensure URLs are absolute
        if (!filter_var($successUrl, FILTER_VALIDATE_URL)) {
            $successUrl = url($successUrl);
        }
        if (!filter_var($failUrl, FILTER_VALIDATE_URL)) {
            $failUrl = url($failUrl);
        }
        if (!filter_var($cancelUrl, FILTER_VALIDATE_URL)) {
            $cancelUrl = url($cancelUrl);
        }
        if (!filter_var($ipnUrl, FILTER_VALIDATE_URL)) {
            $ipnUrl = url($ipnUrl);
        }

        // Determine product category and profile based on purchase type
        // SSLCommerz product_profile options: 'general' | 'physical-goods' | 'digital-goods' | 'services'
        $hasPhysicalProduct = $purchase->has_physical_product ?? false;
        $itemType = $purchase->item_type ?? 'general'; // For logging only
        
        // Use 'education' as product category for all products
        $productCategory = 'education';
        
        // Set product profile based on whether it's physical or digital
        if ($hasPhysicalProduct) {
            // Physical products (print copy handnotes, courses with books)
            $productProfile = 'physical-goods';
        } else {
            // Digital products (soft copy handnotes, courses without books)
            $productProfile = 'digital-goods';
        }
        
        // Use custom amount if provided (for split payments), otherwise use purchase total
        // Always round to whole number (0 decimal places)
        $paymentAmount = $customAmount !== null ? round((float) $customAmount, 0) : round((float) $purchase->total, 0);
        
        // Prepare payment data
        $postData = [
            'store_id'         => trim($storeId),
            'store_passwd'     => trim($storePassword),
            'total_amount'     => number_format($paymentAmount, 0, '.', ''),
            'currency'         => strtoupper(trim($currency)),
            'tran_id'          => (string) $tranId, // Use validated transaction ID (explicitly cast to string)
            'success_url'      => $successUrl,
            'fail_url'         => $failUrl,
            'cancel_url'       => $cancelUrl,
            'ipn_url'          => $ipnUrl,
            'cus_name'         => $customerName,
            'cus_email'        => $customerEmail,
            'cus_phone'        => $customerPhone,
            'cus_add1'         => $customerAddress,
            'cus_add2'         => '',
            'cus_city'         => $customerCity,
            'cus_state'        => $customerState,
            'cus_postcode'     => $customerPostcode,
            'cus_country'      => $customerCountry,
            'cus_fax'          => '',
            'shipping_method'  => 'NO',
            'num_of_item'      => max(1, count($purchase->items ?? [])),
            'product_name'     => $this->sanitizeProductName($purchase->item_title ?? 'Order'),
            'product_category' => substr($productCategory, 0, 50),
            'product_profile'  => $productProfile,
        ];
        
        // Validate all required fields are not empty
        $requiredFields = ['store_id', 'store_passwd', 'total_amount', 'currency', 'tran_id', 'success_url', 'fail_url', 'cancel_url', 'ipn_url', 'cus_name', 'cus_email', 'cus_phone', 'cus_add1', 'cus_city', 'cus_state', 'cus_postcode', 'cus_country'];
        $missingFields = [];
        foreach ($requiredFields as $field) {
            if (empty($postData[$field])) {
                $missingFields[] = $field;
            }
        }
        
        if (!empty($missingFields)) {
            Log::error('SSLCommerz: Missing required fields', [
                'missing_fields' => $missingFields,
                'purchase_id' => $purchase->id,
                'post_data' => array_intersect_key($postData, array_flip($requiredFields)),
            ]);
            return [
                'success' => false,
                'message' => 'Payment gateway configuration error. Missing required fields: ' . implode(', ', $missingFields),
            ];
        }

        // Log request data (without sensitive password)
        $logData = $postData;
        $logData['store_passwd'] = '***HIDDEN***';
        Log::info('SSLCommerz Request', [
            'purchase_id' => $purchase->id,
            'original_invoice_number' => $purchase->invoice_number,
            'tran_id' => $tranId,
            'tran_id_length' => strlen($tranId),
            'total_amount' => $postData['total_amount'],
            'currency' => $postData['currency'],
            'is_sandbox' => $isSandbox,
            'customer_phone' => $customerPhone,
            'customer_email' => $customerEmail,
            'customer_name' => $customerName,
            'product_name' => $postData['product_name'],
            'product_name_length' => strlen($postData['product_name']),
            'product_category' => $postData['product_category'],
            'product_profile' => $postData['product_profile'],
            'has_physical_product' => $hasPhysicalProduct,
            'item_type' => $itemType,
            'urls' => [
                'success' => $successUrl,
                'fail' => $failUrl,
                'cancel' => $cancelUrl,
                'ipn' => $ipnUrl,
            ],
            'request_data' => $logData,
        ]);

        try {
            // Increase timeout to handle slow connections
            // Connection timeout: 60 seconds (for DNS resolution and initial connection)
            // Request timeout: 120 seconds (for full request/response)
            $response = Http::timeout(120)
                ->connectTimeout(60)
                ->retry(3, 2000) // Retry 3 times with 2 second delay between retries
                ->asForm()
                ->post($apiUrl, $postData);
            
            $responseData = $response->body();

            // Log without sensitive data (but include more details for debugging)
            Log::info('SSLCommerz Response', [
                'status'           => $response->status(),
                'status_code'      => $response->status(),
                'response_preview' => substr($responseData, 0, 1000),
                'response_length'  => strlen($responseData),
                'purchase_id'      => $purchase->id,
                'tran_id'          => $purchase->invoice_number,
            ]);

            // Check if response is not successful (4xx, 5xx)
            if (!$response->successful()) {
                Log::error('SSLCommerz HTTP error response', [
                    'status'          => $response->status(),
                    'status_code'     => $response->status(),
                    'response_body'   => substr($responseData, 0, 2000),
                    'purchase_id'     => $purchase->id,
                    'tran_id'         => $purchase->invoice_number,
                ]);
                
                // Try to parse error message from response
                $errorMessage = 'Failed to connect to payment gateway.';
                $jsonData = json_decode($responseData, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    if (isset($jsonData['failedreason'])) {
                        $errorMessage = $jsonData['failedreason'];
                    } elseif (isset($jsonData['message'])) {
                        $errorMessage = $jsonData['message'];
                    } elseif (isset($jsonData['error'])) {
                        $errorMessage = $jsonData['error'];
                    }
                } elseif (preg_match('/<error[^>]*>(.*?)<\/error>/i', $responseData, $matches)) {
                    $errorMessage = trim($matches[1]);
                } elseif (preg_match('/error[:\s]+([^\n<]+)/i', $responseData, $matches)) {
                    $errorMessage = trim($matches[1]);
                }
                
                return [
                    'success' => false,
                    'message' => $errorMessage . ' (HTTP ' . $response->status() . ')',
                ];
            }

            if ($response->successful()) {
                // Check if response is HTML error page (SSLCommerz sometimes returns HTML error pages with 200 status)
                // This happens when requests are rejected by SSLCommerz security/firewall
                if (stripos($responseData, '<html') !== false || stripos($responseData, '<!DOCTYPE') !== false) {
                    // Try to extract error message from HTML
                    $errorMessage = 'Payment gateway rejected the request.';
                    $supportId = null;
                    
                    // Check for common HTML error patterns
                    if (preg_match('/<title[^>]*>(.*?)<\/title>/i', $responseData, $titleMatches)) {
                        $title = trim(strip_tags($titleMatches[1]));
                        if (stripos($title, 'rejected') !== false || stripos($title, 'error') !== false) {
                            $errorMessage = $title;
                        }
                    }
                    
                    // Extract body text
                    if (preg_match('/<body[^>]*>(.*?)<\/body>/is', $responseData, $bodyMatches)) {
                        $bodyText = strip_tags($bodyMatches[1]);
                        $bodyText = preg_replace('/\s+/', ' ', $bodyText);
                        $bodyText = trim($bodyText);
                        
                        // Look for specific error messages
                        if (stripos($bodyText, 'Request Rejected') !== false) {
                            $errorMessage = 'Request was rejected by payment gateway. This may be due to IP whitelisting, invalid credentials, or security restrictions.';
                            
                            // Try to extract support ID (format: "Your support ID is: 16164985398878184392")
                            // Try multiple patterns to catch different formats
                            if (preg_match('/support\s+id\s+is[:\s]+([0-9]+)/i', $bodyText, $supportIdMatches)) {
                                $supportId = trim($supportIdMatches[1]);
                                $errorMessage .= ' Please contact SSLCommerz support with Support ID: ' . $supportId;
                            } elseif (preg_match('/support\s+id[:\s]+([0-9]+)/i', $bodyText, $supportIdMatches)) {
                                $supportId = trim($supportIdMatches[1]);
                                $errorMessage .= ' Please contact SSLCommerz support with Support ID: ' . $supportId;
                            } elseif (preg_match('/id\s+is[:\s]+([0-9]+)/i', $bodyText, $supportIdMatches)) {
                                $supportId = trim($supportIdMatches[1]);
                                $errorMessage .= ' Please contact SSLCommerz support with Support ID: ' . $supportId;
                            } else {
                                $errorMessage .= ' Please contact SSLCommerz support or your administrator.';
                            }
                        } elseif (stripos($bodyText, 'rejected') !== false) {
                            $errorMessage = 'Request was rejected by payment gateway. Please verify your SSLCommerz store credentials and IP whitelisting settings.';
                        } elseif (!empty($bodyText) && strlen($bodyText) < 500) {
                            $errorMessage = $bodyText;
                        }
                    }
                    
                    Log::error('SSLCommerz HTML error response', [
                        'response_preview' => substr($responseData, 0, 2000),
                        'response_length' => strlen($responseData),
                        'purchase_id' => $purchase->id,
                        'tran_id' => $tranId,
                        'status_code' => $response->status(),
                        'error_message' => $errorMessage,
                        'support_id' => $supportId,
                    ]);
                    
                    // Create payment record for failed initialization
                    $this->createPaymentRecord($purchase, $tranId, [
                        'status' => 'failed',
                        'sslcmz_status' => 'REJECTED',
                        'sslcmz_message' => $errorMessage,
                        'sslcmz_response' => ['html_response' => substr($responseData, 0, 5000)],
                        'error_message' => $errorMessage,
                        'amount' => $purchase->total,
                        'currency' => $currency,
                    ]);
                    
                    return [
                        'success' => false,
                        'message' => $errorMessage,
                    ];
                }
                
                // Check for JSON response
                $jsonData = json_decode($responseData, true);
                if (json_last_error() === JSON_ERROR_NONE && isset($jsonData['status'])) {
                    if ($jsonData['status'] === 'SUCCESS' && isset($jsonData['GatewayPageURL'])) {
                        // Create payment record for tracking
                        $this->createPaymentRecord($purchase, $tranId, [
                            'status' => 'pending',
                            'sslcmz_status' => 'SUCCESS',
                            'sslcmz_message' => 'Payment initialized successfully',
                            'sslcmz_response' => $jsonData,
                            'gateway_page_url' => $jsonData['GatewayPageURL'] ?? null,
                            'redirect_gateway_url' => $jsonData['redirectGatewayURL'] ?? null,
                            'amount' => $paymentAmount,
                            'currency' => $currency,
                        ]);
                        
                        return [
                            'success'     => true,
                            'payment_url' => $jsonData['GatewayPageURL'],
                        ];
                    } elseif ($jsonData['status'] === 'FAILED') {
                        $errorMessage = $jsonData['failedreason'] ?? $jsonData['message'] ?? 'Payment initialization failed';
                        
                        // Provide more specific error messages
                        $failedReason = strtolower($errorMessage);
                        if (strpos($failedReason, 'invalid information') !== false) {
                            $errorMessage = 'Invalid payment information. Please check your store credentials and transaction details.';
                        } elseif (strpos($failedReason, 'store') !== false && strpos($failedReason, 'invalid') !== false) {
                            $errorMessage = 'Invalid store credentials. Please verify your SSLCommerz store ID and password.';
                        } elseif (strpos($failedReason, 'transaction') !== false || strpos($failedReason, 'tran_id') !== false) {
                            $errorMessage = 'Transaction ID error. The transaction ID may already be in use or invalid format.';
                        }
                        
                        // Prepare log data without sensitive info
                        $errorLogData = $postData;
                        $errorLogData['store_passwd'] = '***HIDDEN***';
                        
                        $errorMessageForLog = $jsonData['failedreason'] ?? 'Unknown';
                        
                        // Create payment record for failed initialization
                        $this->createPaymentRecord($purchase, $tranId, [
                            'status' => 'failed',
                            'sslcmz_status' => 'FAILED',
                            'sslcmz_message' => $errorMessageForLog,
                            'sslcmz_response' => $jsonData,
                            'error_message' => $errorMessage,
                            'amount' => $purchase->total,
                            'currency' => $currency,
                        ]);
                        
                        Log::error('SSLCommerz failed', [
                            'response' => $jsonData,
                            'failed_reason' => $errorMessageForLog,
                            'purchase_id' => $purchase->id,
                            'original_invoice_number' => $purchase->invoice_number,
                            'tran_id' => $tranId,
                            'tran_id_length' => strlen($tranId),
                            'total_amount' => $postData['total_amount'],
                            'currency' => $postData['currency'],
                            'is_sandbox' => $isSandbox,
                            'store_id_length' => strlen($postData['store_id']),
                            'store_id_preview' => substr($postData['store_id'], 0, 8) . '...',
                            'customer_phone' => $customerPhone,
                            'customer_email' => $customerEmail,
                            'customer_name' => $customerName,
                            'product_name' => $postData['product_name'],
                            'urls' => [
                                'success' => $successUrl,
                                'fail' => $failUrl,
                                'cancel' => $cancelUrl,
                                'ipn' => $ipnUrl,
                            ],
                            'request_data' => $errorLogData,
                        ]);
                        return [
                            'success' => false,
                            'message' => $errorMessage,
                        ];
                    } else {
                        // Unknown status
                        Log::error('SSLCommerz unknown status', [
                            'response' => $jsonData,
                            'purchase_id' => $purchase->id,
                            'tran_id' => $purchase->invoice_number,
                        ]);
                        return [
                            'success' => false,
                            'message' => $jsonData['failedreason'] ?? $jsonData['message'] ?? 'Unknown error from payment gateway.',
                        ];
                    }
                }

                // Check for HTML form response
                if (preg_match('/<form[^>]*action="([^"]*)"/i', $responseData, $matches)) {
                    return [
                        'success'     => true,
                        'payment_url' => $matches[1],
                    ];
                }

                // Check for direct URL in response
                if (preg_match('/https?:\/\/[^\s<>"]+/i', $responseData, $urlMatches)) {
                    $potentialUrl = $urlMatches[0];
                    if (strpos($potentialUrl, 'sslcommerz.com') !== false) {
                        return [
                            'success'     => true,
                            'payment_url' => $potentialUrl,
                        ];
                    }
                }

                Log::error('SSLCommerz invalid response format', [
                    'response_length'  => strlen($responseData),
                    'response_preview' => substr($responseData, 0, 2000),
                    'purchase_id'      => $purchase->id,
                    'tran_id'          => $purchase->invoice_number,
                    'status_code'      => $response->status(),
                ]);

                return [
                    'success' => false,
                    'message' => 'Invalid response format from payment gateway. Please contact support.',
                ];
            }
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error('SSLCommerz connection error', [
                'message' => $e->getMessage(),
                'url'     => $apiUrl,
                'sandbox' => $isSandbox,
            ]);
            
            $errorMessage = 'Unable to connect to payment gateway. ';
            if (strpos($e->getMessage(), 'Resolving timed out') !== false || strpos($e->getMessage(), 'DNS') !== false) {
                $errorMessage .= 'DNS resolution failed. Please check your internet connection or DNS settings.';
            } elseif (strpos($e->getMessage(), 'timeout') !== false) {
                $errorMessage .= 'Connection timeout. The payment gateway server may be slow or unreachable.';
            } else {
                $errorMessage .= 'Please check your internet connection and try again.';
            }
            
            return [
                'success' => false,
                'message' => $errorMessage,
            ];
        } catch (\Exception $e) {
            Log::error('SSLCommerz initialization error', [
                'message' => $e->getMessage(),
                'url'     => $apiUrl,
                'trace'   => $e->getTraceAsString(),
            ]);
            
            // Provide user-friendly error messages
            $errorMessage = 'Payment initialization failed. Please try again.';
            if (strpos($e->getMessage(), 'timeout') !== false || strpos($e->getMessage(), 'Resolving timed out') !== false) {
                $errorMessage = 'Connection timeout. The payment gateway server may be slow or unreachable. Please check your internet connection and try again.';
            } elseif (strpos($e->getMessage(), 'cURL error 28') !== false) {
                $errorMessage = 'Connection timeout. Please check your internet connection, firewall settings, or try again later.';
            } elseif (strpos($e->getMessage(), 'cURL error') !== false) {
                $errorMessage = 'Network error occurred. Please check your internet connection and try again later.';
            }
            
            return [
                'success' => false,
                'message' => $errorMessage,
            ];
        }
    }

    /**
     * Verify payment with SSLCommerz
     */
    public function verifyPayment(string $tranId, float $amount): bool
    {
        $storeId       = SiteSetting::getValue('sslcommerz_store_id');
        $storePassword = SiteSetting::getValue('sslcommerz_store_password');
        $isSandbox     = SiteSetting::getValue('sslcommerz_sandbox_mode', '1') == '1';

        if (empty($storeId) || empty($storePassword)) {
            Log::error('SSLCommerz verification failed: Missing configuration');
            return false;
        }

        $apiUrl = $isSandbox
            ? 'https://sandbox.sslcommerz.com/validator/api/validationserverAPI.php'
            : 'https://securepay.sslcommerz.com/validator/api/validationserverAPI.php';

        try {
            $valId = request()->get('val_id');

            if (empty($valId)) {
                Log::error('SSLCommerz verification failed: Missing val_id');
                return false;
            }

            $response = Http::timeout(120)
                ->connectTimeout(60)
                ->retry(3, 2000)
                ->get($apiUrl, [
                    'val_id'       => $valId,
                    'store_id'     => $storeId,
                    'store_passwd' => $storePassword,
                    'format'       => 'json',
                ]);

            if ($response->successful()) {
                $data = $response->json();

                // Validate all required fields
                // SSLCommerz can return either 'VALID' or 'VALIDATED' status
                if (! isset($data['status']) || ! in_array($data['status'], ['VALID', 'VALIDATED'])) {
                    Log::warning('SSLCommerz verification: Invalid status', ['data' => $data]);
                    return false;
                }

                if (! isset($data['tran_id']) || $data['tran_id'] !== $tranId) {
                    Log::warning('SSLCommerz verification: Transaction ID mismatch', [
                        'expected' => $tranId,
                        'received' => $data['tran_id'] ?? null,
                    ]);
                    return false;
                }

                // Round both amounts to whole numbers for comparison
                $expectedAmount = round((float) $amount, 0);
                $receivedAmount = round((float) ($data['amount'] ?? 0), 0);
                
                if (! isset($data['amount']) || abs($receivedAmount - $expectedAmount) >= 1) {
                    Log::warning('SSLCommerz verification: Amount mismatch', [
                        'expected' => $expectedAmount,
                        'received' => $receivedAmount,
                        'difference' => abs($receivedAmount - $expectedAmount),
                    ]);
                    return false;
                }

                return true;
            }

            return false;
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error('SSLCommerz verification connection error', [
                'message' => $e->getMessage(),
                'url'     => $apiUrl,
            ]);
            return false;
        } catch (\Exception $e) {
            Log::error('SSLCommerz verification error', [
                'message' => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);
            return false;
        }
    }

    /**
     * Sanitize product name for SSLCommerz
     * Remove or replace special characters that might cause issues
     * Remove () brackets as per requirement
     */
    private function sanitizeProductName(string $productName): string
    {
        // Remove () brackets
        $sanitized = preg_replace('/[()]/', '', $productName);
        
        // Remove or replace other problematic characters
        // Keep alphanumeric, spaces, hyphens, and basic punctuation (but no brackets)
        $sanitized = preg_replace('/[^\p{L}\p{N}\s\-.,]/u', '', $sanitized);
        
        // Limit length to 255 characters (SSLCommerz requirement)
        $sanitized = substr(trim($sanitized), 0, 255);
        
        // Ensure it's not empty
        if (empty($sanitized)) {
            $sanitized = 'Order';
        }
        
        return $sanitized;
    }

    /**
     * Create or update payment record for tracking
     */
    private function createPaymentRecord(Purchase $purchase, string $transactionId, array $data): SslcmzPayment
    {
        // Use amount from data if provided (for split payments), otherwise use purchase total
        // Always round to whole number
        $amount = isset($data['amount']) ? round((float) $data['amount'], 0) : round((float) $purchase->total, 0);
        
        return SslcmzPayment::updateOrCreate(
            [
                'purchase_id' => $purchase->id,
                'transaction_id' => $transactionId,
            ],
            array_merge([
                'purchase_id' => $purchase->id,
                'transaction_id' => $transactionId,
                'amount' => $amount,
                'currency' => 'BDT',
                'status' => 'pending',
            ], $data)
        );
    }
}
