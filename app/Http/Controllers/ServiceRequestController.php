<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceRequest;
use App\Models\Purchase;
use App\Models\Division;
use App\Models\SiteSetting;
use App\Services\EcommercePurchasePayload;
use App\Services\SSLCommerzService;
use App\Support\PurchaseAnalytics;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class ServiceRequestController extends Controller
{
    public function index()
    {
        $services = Service::where('is_active', true)
            ->orderBy('order')
            ->get()
            ->map(function ($service) {
                return [
                    'id' => $service->id,
                    'name' => $service->name,
                    'slug' => $service->slug,
                    'description' => $service->description,
                    'short_description' => $service->short_description,
                    'price' => $service->price,
                    'image' => $service->image ? Storage::disk('public')->url($service->image) : null,
                    'requires_payment' => $service->requires_payment,
                    'order' => $service->order ?? 0,
                ];
            });
        
        return Inertia::render('Services', [
            'services' => $services,
        ]);
    }

    public function show(Service $service)
    {
        if (!$service->is_active) {
            abort(404);
        }

        $service->load(['fields', 'fileRequirements']);
        
        $divisions = Division::active()->ordered()->get();
        
        // Get prefilled billing data if user is logged in
        $prefilledBilling = null;
        if (Auth::check()) {
            $user = Auth::user();
            $lastPurchase = $user->purchases()
                ->whereNotNull('billing_name')
                ->latest('purchased_at')
                ->first();
            
            if ($lastPurchase) {
                $prefilledBilling = [
                    'name' => $lastPurchase->billing_name ?: $user->name,
                    'phone' => $lastPurchase->billing_phone ?: $user->phone,
                    'email' => $lastPurchase->billing_email ?: $user->email,
                    'country' => $lastPurchase->billing_country ?: 'Bangladesh',
                    'street' => $lastPurchase->billing_street ?: ($user->address ?? null),
                    'division_id' => $lastPurchase->billing_division_id,
                    'district_id' => $lastPurchase->billing_district_id,
                    'thana_id' => $lastPurchase->billing_thana_id,
                    'post' => $lastPurchase->billing_post,
                ];
            } else {
                $prefilledBilling = [
                    'name' => $user->name,
                    'phone' => $user->phone,
                    'email' => $user->email,
                    'country' => 'Bangladesh',
                    'street' => $user->address ?? null,
                    'division_id' => null,
                    'district_id' => null,
                    'thana_id' => null,
                    'post' => null,
                ];
            }
        }
        
        return Inertia::render('ServiceRequest', [
            'service' => [
                'id' => $service->id,
                'name' => $service->name,
                'slug' => $service->slug,
                'description' => $service->description,
                'short_description' => $service->short_description,
                'price' => $service->price,
                'image' => $service->image ? Storage::disk('public')->url($service->image) : null,
                'requires_payment' => $service->requires_payment,
                'requires_courier_charge' => $service->requires_courier_charge,
                'instructions' => $service->instructions,
                'show_description' => $service->show_description,
                'fields' => $service->fields->map(function ($field) {
                    return [
                        'id' => $field->id,
                        'label' => $field->label,
                        'name' => $field->name,
                        'type' => $field->type,
                        'options' => $field->options,
                        'placeholder' => $field->placeholder,
                        'help_text' => $field->help_text,
                        'is_required' => $field->is_required,
                        'validation_rules' => $field->validation_rules,
                        'order' => $field->order,
                    ];
                }),
                'file_requirements' => $service->fileRequirements->map(function ($req) {
                    return [
                        'id' => $req->id,
                        'label' => $req->label,
                        'name' => $req->name,
                        'description' => $req->description,
                        'allowed_types' => $req->allowed_types,
                        'max_size' => $req->max_size,
                        'is_required' => $req->is_required,
                        'allow_multiple' => $req->allow_multiple,
                        'order' => $req->order,
                    ];
                }),
            ],
            'divisions' => $divisions,
            'prefilledBilling' => $prefilledBilling,
            'isLoggedIn' => Auth::check(),
        ]);
    }

    /**
     * Calculate charges for a service (courier charge and payment processing fee)
     */
    public function calculateCharges(Request $request, Service $service)
    {
        if (!$service->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Service is not available.',
            ], 400);
        }

        $request->validate([
            'thana_id' => 'nullable|exists:thanas,id',
            'payment_method' => 'nullable|in:cod,sslcommerz',
        ]);

        $subtotal = $service->price;
        $paymentProcessingFee = 0;
        $courierCharge = 0;
        
        // Get payment method (default to sslcommerz if payment is required but method not specified)
        $paymentMethod = $request->input('payment_method');
        if ($service->requires_payment && $service->price > 0 && !$paymentMethod) {
            $paymentMethod = 'sslcommerz'; // Default to SSL Commerz for fee calculation
        }

        // Calculate payment processing fee only for SSL Commerz payments
        if ($paymentMethod === 'sslcommerz' && $subtotal > 0) {
            $processingFeePercent = SiteSetting::getValue('payment_processing_fee_percent');
            $processingFeePercent = $processingFeePercent !== null ? (float) $processingFeePercent : null;
            
            if ($processingFeePercent !== null && $processingFeePercent > 0) {
                $paymentProcessingFee = round(($subtotal * $processingFeePercent) / 100, 2);
            }
        }

        // Calculate courier charge if enabled for this service
        if ($service->requires_courier_charge) {
            $thanaId = $request->input('thana_id');
            $courierCharge = $this->calculateCourierCharge($thanaId);
        }

        $total = $subtotal + $paymentProcessingFee + $courierCharge;

        return response()->json([
            'success' => true,
            'subtotal' => $subtotal,
            'payment_processing_fee' => $paymentProcessingFee,
            'courier_charge' => $courierCharge,
            'total' => $total,
        ]);
    }

    public function store(Request $request, Service $service)
    {
        if (!$service->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Service is not available.',
            ], 400);
        }

        DB::beginTransaction();
        
        try {
            // Validate files first (manually, as Laravel's array validation doesn't work well with files)
            $fileErrors = [];
            foreach ($service->fileRequirements as $fileReq) {
                $files = $request->file('files.' . $fileReq->name, []);
                $validFiles = [];
                
                if (is_array($files)) {
                    foreach ($files as $file) {
                        if ($file && $file->isValid()) {
                            $validFiles[] = $file;
                        }
                    }
                }
                
                // Check if required files are present
                if ($fileReq->is_required && empty($validFiles)) {
                    $fileErrors['files.' . $fileReq->name] = [$fileReq->label . ' is required.'];
                }
                
                // Validate file types and sizes
                $allowedTypes = $fileReq->allowed_types ? array_map('trim', explode(',', $fileReq->allowed_types)) : ['*'];
                $maxSize = $fileReq->max_size ? $fileReq->max_size * 1024 : 500 * 1024; // Convert KB to bytes, default 500KB
                
                foreach ($validFiles as $index => $file) {
                    // Check file type
                    if ($allowedTypes[0] !== '*') {
                        $extension = strtolower($file->getClientOriginalExtension());
                        if (!in_array($extension, array_map('strtolower', $allowedTypes))) {
                            $fileErrors['files.' . $fileReq->name . '.' . $index] = [
                                'File type must be: ' . implode(', ', $allowedTypes)
                            ];
                        }
                    }
                    
                    // Check file size
                    if ($file->getSize() > $maxSize) {
                        // Display size in KB if less than 1MB, otherwise in MB
                        if ($maxSize < 1024 * 1024) {
                            $maxSizeKB = round($maxSize / 1024, 0);
                            $fileErrors['files.' . $fileReq->name . '.' . $index] = [
                                'File size must not exceed ' . $maxSizeKB . ' KB'
                            ];
                        } else {
                            $maxSizeMB = round($maxSize / 1024 / 1024, 2);
                            $fileErrors['files.' . $fileReq->name . '.' . $index] = [
                                'File size must not exceed ' . $maxSizeMB . ' MB'
                            ];
                        }
                    }
                }
            }
            
            // If there are file errors, return them
            if (!empty($fileErrors)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed.',
                    'errors' => $fileErrors,
                ], 422);
            }
            
            // Build validation rules from service fields
            $rules = [];
            
            foreach ($service->fields as $field) {
                $fieldRules = [];
                
                if ($field->is_required) {
                    $fieldRules[] = 'required';
                } else {
                    $fieldRules[] = 'nullable';
                }
                
                switch ($field->type) {
                    case 'email':
                        $fieldRules[] = 'email';
                        break;
                    case 'number':
                        $fieldRules[] = 'numeric';
                        break;
                    case 'date':
                        $fieldRules[] = 'date';
                        break;
                }
                
                if ($field->validation_rules) {
                    $fieldRules[] = $field->validation_rules;
                }
                
                $rules['fields.' . $field->name] = implode('|', $fieldRules);
            }
            
            // Customer info validation (for billing in Purchase)
            $rules['billing_name'] = 'required|string|max:255';
            $rules['billing_email'] = 'nullable|email|max:255';
            $rules['billing_phone'] = 'required|string|regex:/^01[3-9]\d{8}$/';
            $rules['billing_street'] = 'required|string|max:500';
            $rules['billing_division_id'] = 'required|exists:divisions,id';
            $rules['billing_district_id'] = 'required|exists:districts,id';
            $rules['billing_thana_id'] = 'required|exists:thanas,id';
            $rules['billing_post'] = 'nullable|string|max:20';
            $rules['billing_country'] = 'required|string|max:100';
            
            // Validate payment method if payment is required
            if ($service->requires_payment && $service->price > 0) {
                $rules['payment_method'] = 'required|in:cod,sslcommerz';
            }
            
            $validated = $request->validate($rules);
            
            // Determine payment method first (needed for fee calculation)
            $paymentMethod = null;
            if ($service->requires_payment && $service->price > 0) {
                $paymentMethod = $validated['payment_method'] ?? 'sslcommerz';
            }
            
            // Calculate charges
            $subtotal = $service->price;
            $paymentProcessingFee = 0;
            $courierCharge = 0;
            
            // Calculate payment processing fee only for SSL Commerz payments
            if ($paymentMethod === 'sslcommerz' && $subtotal > 0) {
                $processingFeePercent = SiteSetting::getValue('payment_processing_fee_percent');
                $processingFeePercent = $processingFeePercent !== null ? (float) $processingFeePercent : null;
                
                if ($processingFeePercent !== null && $processingFeePercent > 0) {
                    $paymentProcessingFee = round(($subtotal * $processingFeePercent) / 100, 2);
                }
            }
            
            // Calculate courier charge if enabled for this service
            if ($service->requires_courier_charge) {
                $courierCharge = $this->calculateCourierCharge($validated['billing_thana_id']);
            }
            
            $total = $subtotal + $paymentProcessingFee + $courierCharge;
            
            // Determine payment status
            $paymentStatus = 'completed';
            if ($paymentMethod === 'sslcommerz') {
                $paymentStatus = 'pending';
            }
            
            // Create Purchase first (reusing existing purchase system)
            $purchase = Purchase::create([
                'user_id' => Auth::id(), // Will be null for guest users
                'item_type' => 'service',
                'item_id' => $service->id,
                'item_title' => $service->name . ' - Service Request',
                'items' => [
                    [
                        'type' => 'service',
                        'id' => $service->id,
                        'name' => $service->name,
                        'price' => $service->price,
                        'quantity' => 1,
                        'total' => $service->price,
                        'metadata' => [
                            'service_id' => $service->id,
                        ]
                    ]
                ],
                'subtotal' => $subtotal,
                'discount' => 0,
                'tax' => 0,
                'payment_processing_fee' => $paymentProcessingFee,
                'courier_charge' => $courierCharge,
                'total' => $total,
                'payment_method' => $paymentMethod,
                'payment_status' => $paymentStatus,
                'status' => ($paymentMethod === 'cod') ? 'completed' : 'pending',
                'purchased_at' => now(),
                'billing_name' => $validated['billing_name'],
                'billing_phone' => $validated['billing_phone'],
                'billing_email' => $validated['billing_email'],
                'billing_street' => $validated['billing_street'],
                'billing_division_id' => $validated['billing_division_id'],
                'billing_district_id' => $validated['billing_district_id'],
                'billing_thana_id' => $validated['billing_thana_id'],
                'billing_post' => $validated['billing_post'] ?? null,
                'billing_country' => $validated['billing_country'],
                'has_physical_product' => $service->requires_courier_charge,
            ]);
            
            // Create service request linked to purchase
            $serviceRequest = ServiceRequest::create([
                'service_id' => $service->id,
                'purchase_id' => $purchase->id,
                'user_id' => Auth::id(), // Will be null for guest users
                'status' => 'pending',
            ]);
            
            // Store field data
            if (isset($validated['fields'])) {
                foreach ($validated['fields'] as $fieldName => $value) {
                    $field = $service->fields()->where('name', $fieldName)->first();
                    if ($field) {
                        if (is_array($value)) {
                            $value = json_encode($value);
                        }
                        
                        $serviceRequest->data()->create([
                            'service_field_id' => $field->id,
                            'value' => $value,
                        ]);
                    }
                }
            }
            
            // Store uploaded files (get directly from request since we validated them separately)
            foreach ($service->fileRequirements as $fileReq) {
                $files = $request->file('files.' . $fileReq->name, []);
                
                if (!empty($files) && is_array($files)) {
                    $directory = 'service-requests/' . $serviceRequest->id;
                    if (!Storage::disk('public')->exists($directory)) {
                        Storage::disk('public')->makeDirectory($directory, 0755, true);
                    }
                    
                    foreach ($files as $file) {
                        if ($file && $file->isValid()) {
                            $filename = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();
                            $filePath = $file->storeAs($directory, $filename, 'public');
                            
                            $serviceRequest->files()->create([
                                'service_file_requirement_id' => $fileReq->id,
                                'file_path' => $filePath,
                                'original_filename' => $file->getClientOriginalName(),
                                'file_type' => $file->getMimeType(),
                                'file_size' => $file->getSize(),
                            ]);
                        }
                    }
                }
            }
            
            DB::commit();
            
            // Handle payment based on selected payment method
            if ($service->requires_payment && $service->price > 0 && $paymentMethod === 'sslcommerz') {
                // Only redirect to SSL Commerz if that payment method is selected
                $sslCommerzService = new SSLCommerzService();
                $paymentResult = $sslCommerzService->initializePayment($purchase, Auth::user()); // Will be null for guest users
                
                if ($paymentResult['success'] && isset($paymentResult['payment_url'])) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Service request submitted successfully. Redirecting to payment...',
                        'service_request_id' => $serviceRequest->id,
                        'redirect_url' => $paymentResult['payment_url'],
                    ]);
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => $paymentResult['message'] ?? 'Failed to initialize payment.',
                    ], 400);
                }
            } else {
                // COD or free service - no payment redirect needed
                PurchaseAnalytics::dispatchMetaCapi($purchase, $request);

                return response()->json([
                    'success' => true,
                    'message' => 'Service request submitted successfully!',
                    'service_request_id' => $serviceRequest->id,
                    'redirect_url' => route('service-requests.show', $serviceRequest),
                ]);
            }
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Service request creation failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to submit service request. Please try again.',
            ], 500);
        }
    }

    /**
     * Calculate courier charge for service based on location
     * 
     * @param int|null $thanaId Thana ID to determine if inside or outside Dhaka
     * @return float
     */
    private function calculateCourierCharge(?int $thanaId = null): float
    {
        $courierCharge = 0;

        // Determine if inside or outside Dhaka
        $isInsideDhaka = false;
        if ($thanaId) {
            $insideDhakaThanasJson = SiteSetting::getValue('inside_dhaka_thanas');
            if ($insideDhakaThanasJson) {
                $insideDhakaThanas = json_decode($insideDhakaThanasJson, true);
                if (is_array($insideDhakaThanas)) {
                    $isInsideDhaka = in_array($thanaId, $insideDhakaThanas);
                }
            }
        }

        // Get courier charge settings based on location
        if ($isInsideDhaka) {
            $courierMinQuantity = SiteSetting::getValue('inside_dhaka_minimum_quantity');
            $courierMinAmount = SiteSetting::getValue('inside_dhaka_minimum_amount');
            $courierPerItem = SiteSetting::getValue('inside_dhaka_per_item');
        } else {
            $courierMinQuantity = SiteSetting::getValue('outside_dhaka_minimum_quantity');
            $courierMinAmount = SiteSetting::getValue('outside_dhaka_minimum_amount');
            $courierPerItem = SiteSetting::getValue('outside_dhaka_per_item');
        }

        // Convert string values to numeric if needed
        $courierMinQuantity = $courierMinQuantity !== null ? (int) $courierMinQuantity : null;
        $courierMinAmount = $courierMinAmount !== null ? (float) $courierMinAmount : null;
        $courierPerItem = $courierPerItem !== null ? (float) $courierPerItem : null;

        // Calculate courier charge for service (treated as 1 physical item)
        // Services with courier charge enabled are treated as physical items
        if ($courierMinQuantity !== null && $courierMinAmount !== null && $courierPerItem !== null) {
            $minQuantity = (int) $courierMinQuantity;
            $minAmount = (float) $courierMinAmount;
            $perItem = (float) $courierPerItem;

            // Service is treated as 1 physical item
            $physicalItemCount = 1;

            if ($physicalItemCount <= $minQuantity) {
                // Use minimum charge
                $courierCharge = $minAmount;
            } else {
                // Minimum charge + additional items
                $additionalItems = $physicalItemCount - $minQuantity;
                $courierCharge = $minAmount + ($additionalItems * $perItem);
            }
        }

        return round($courierCharge, 2);
    }

    public function showRequest(ServiceRequest $serviceRequest)
    {
        // Allow access if:
        // 1. User is logged in and owns the request
        // 2. User is admin
        // 3. Request has no user_id (guest request) - allow anyone to view
        if ($serviceRequest->user_id !== null) {
            // Request belongs to a user, check ownership
            if (Auth::id() !== $serviceRequest->user_id && (!Auth::check() || !Auth::user()->isAdmin())) {
                abort(403);
            }
        }
        // If user_id is null (guest request), allow access to anyone
        
        $serviceRequest->load(['service', 'service.fields', 'purchase', 'data.serviceField', 'files.fileRequirement']);

        $ecommercePayload = null;
        if ($serviceRequest->purchase) {
            $ecommercePayload = app(EcommercePurchasePayload::class)->build($serviceRequest->purchase);
        }

        return Inertia::render('ServiceRequestShow', [
            'serviceRequest' => [
                'id' => $serviceRequest->id,
                'request_number' => $serviceRequest->request_number,
                'status' => $serviceRequest->status,
                'payment_status' => $serviceRequest->payment_status,
                'service' => [
                    'name' => $serviceRequest->service->name,
                ],
                'purchase' => $serviceRequest->purchase ? [
                    'invoice_number' => $serviceRequest->purchase->invoice_number,
                    'total' => $serviceRequest->purchase->total,
                    'payment_method' => $serviceRequest->purchase->payment_method,
                    'payment_status' => $serviceRequest->purchase->payment_status,
                ] : null,
                'data' => $serviceRequest->data->map(function ($data) {
                    return [
                        'field_label' => $data->serviceField->label,
                        'value' => $data->value,
                    ];
                }),
                'files' => $serviceRequest->files->map(function ($file) {
                    return [
                        'requirement_label' => $file->fileRequirement->label,
                        'original_filename' => $file->original_filename,
                        'file_url' => $file->file_url,
                    ];
                }),
            ],
            'ecommercePayload' => $ecommercePayload,
        ]);
    }

    /**
     * Download invoice as PDF for a service request
     */
    public function downloadInvoice(ServiceRequest $serviceRequest)
    {
        // Check access permissions
        if ($serviceRequest->user_id !== null) {
            if (Auth::id() !== $serviceRequest->user_id && (!Auth::check() || !Auth::user()->isAdmin())) {
                abort(403, 'Unauthorized access to invoice');
            }
        }

        // Load purchase with relationships
        $purchase = Purchase::with(['billingDivision', 'billingDistrict', 'billingThana'])
            ->findOrFail($serviceRequest->purchase_id);

        $user = $serviceRequest->user_id ? $serviceRequest->user : null;

        // Get logo for invoice
        $logoUrl = null;
        $logoPath = SiteSetting::getValue('logo');
        if ($logoPath && Storage::disk('public')->exists($logoPath)) {
            // Convert logo to base64 for PDF compatibility
            $logoContent = Storage::disk('public')->get($logoPath);
            $fullPath = storage_path('app/public/' . $logoPath);
            $logoMimeType = file_exists($fullPath) ? mime_content_type($fullPath) : 'image/png';
            $logoBase64 = base64_encode($logoContent);
            $logoUrl = 'data:' . $logoMimeType . ';base64,' . $logoBase64;
        }

        // Generate PDF invoice with Unicode support
        $data = [
            'purchase' => $purchase,
            'user' => $user,
            'courier_slip_url' => null,
            'courier_slip_path' => null,
            'logo_url' => $logoUrl,
        ];
        
        // Ensure UTF-8 encoding for the HTML content
        // Add BOM for better UTF-8 handling in PDF
        $html = "\xEF\xBB\xBF" . view('student.invoice', $data)->render();
        
        // Generate PDF using DomPDF
        // Explicitly set UTF-8 encoding
        $pdf = Pdf::loadHTML($html);
        $pdf->setPaper('a4', 'portrait');
        
        // Enable Unicode support for Bengali complex text
        $pdf->setOption('enable-local-file-access', true);
        $pdf->setOption('isHtml5ParserEnabled', true);
        $pdf->setOption('isRemoteEnabled', false);
        $pdf->setOption('defaultFont', 'solaimanlipi');
        // Disable font subsetting for complex Bengali text (ligatures/conjuncts)
        // Subsetting can remove necessary glyphs for proper rendering
        $pdf->setOption('enableFontSubsetting', false);
        // Ensure proper Unicode encoding
        $pdf->setOption('isPhpEnabled', false);
        $pdf->setOption('isJavascriptEnabled', false);
        // Explicitly set encoding to UTF-8
        $pdf->setOption('defaultEncoding', 'UTF-8');

        $filename = 'invoice-' . $purchase->invoice_number . '.pdf';
        
        // Use the download method which properly sets headers
        return $pdf->download($filename);
    }

    /**
     * View invoice as HTML (for preview in iframe)
     */
    public function viewInvoice(ServiceRequest $serviceRequest)
    {
        // Check access permissions
        if ($serviceRequest->user_id !== null) {
            if (Auth::id() !== $serviceRequest->user_id && (!Auth::check() || !Auth::user()->isAdmin())) {
                abort(403, 'Unauthorized access to invoice');
            }
        }

        // Load purchase with relationships
        $purchase = Purchase::with(['billingDivision', 'billingDistrict', 'billingThana'])
            ->findOrFail($serviceRequest->purchase_id);

        $user = $serviceRequest->user_id ? $serviceRequest->user : null;

        // Get logo for invoice
        $logoUrl = null;
        $logoPath = SiteSetting::getValue('logo');
        if ($logoPath && Storage::disk('public')->exists($logoPath)) {
            $logoUrl = Storage::disk('public')->url($logoPath);
        }

        return view('student.invoice', [
            'purchase' => $purchase,
            'user' => $user,
            'courier_slip_url' => null,
            'courier_slip_path' => null,
            'logo_url' => $logoUrl,
        ]);
    }
}

