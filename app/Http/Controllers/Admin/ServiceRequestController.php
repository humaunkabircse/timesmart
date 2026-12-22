<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use App\Models\Service;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ServiceRequestsExport;
use App\Exports\ServiceRequestsCourierSlipsExport;
use Barryvdh\DomPDF\Facade\Pdf;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ServiceRequestController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view service request', only: ['index', 'show', 'exportExcel', 'exportPdf', 'downloadCourierSlip', 'downloadCourierSlipExcel']),
            new Middleware('permission:edit service request', only: ['updateStatus', 'bulkUpdateCourierStatus']),
            new Middleware('permission:delete service request', only: ['destroy']),
        ];
    }
    public function index(Request $request)
    {
        $services = Service::orderBy('name')->get();

        $query = ServiceRequest::with(['service', 'user', 'purchase']);

        // Filter by service
        if ($request->has('filter_service_id') && $request->filter_service_id) {
            $query->where('service_id', $request->filter_service_id);
        }

        // Filter by payment status
        if ($request->has('filter_payment_status') && $request->filter_payment_status) {
            $query->whereHas('purchase', function ($q) use ($request) {
                $q->where('payment_status', $request->filter_payment_status);
            });
        }

        // Filter by request status
        if ($request->has('filter_status') && $request->filter_status) {
            $query->where('status', $request->filter_status);
        }

        // Filter by date range
        if ($request->has('filter_date_from') && $request->filter_date_from) {
            $query->whereDate('created_at', '>=', $request->filter_date_from);
        }

        if ($request->has('filter_date_to') && $request->filter_date_to) {
            $query->whereDate('created_at', '<=', $request->filter_date_to);
        }

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('request_number', 'like', "%{$search}%")
                    ->orWhereHas('service', function ($serviceQuery) use ($search) {
                        $serviceQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('purchase', function ($purchaseQuery) use ($search) {
                        $purchaseQuery->where('billing_name', 'like', "%{$search}%")
                            ->orWhere('billing_email', 'like', "%{$search}%")
                            ->orWhere('billing_phone', 'like', "%{$search}%");
                    })
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
            });
        }

        $requests = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();

        $shippingStatuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];

        return view('admin.service-requests.index', compact('requests', 'services', 'shippingStatuses'));
    }

    public function show(ServiceRequest $serviceRequest)
    {
        $serviceRequest->load([
            'service',
            'service.fields',
            'user',
            'purchase',
            'data.serviceField',
            'files.fileRequirement'
        ]);

        return view('admin.service-requests.show', compact('serviceRequest'));
    }

    public function updateStatus(Request $request, ServiceRequest $serviceRequest)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,in_progress,completed,cancelled',
            'admin_notes' => 'nullable|string',
        ]);

        $serviceRequest->update($validated);

        return redirect()->back()->with('success', 'Status updated successfully.');
    }

    /**
     * Export service requests to Excel
     */
    public function exportExcel(Request $request)
    {
        $query = ServiceRequest::with(['service', 'user', 'purchase']);

        // Apply same filters as index
        if ($request->has('filter_service_id') && $request->filter_service_id) {
            $query->where('service_id', $request->filter_service_id);
        }

        if ($request->has('filter_payment_status') && $request->filter_payment_status) {
            $query->whereHas('purchase', function ($q) use ($request) {
                $q->where('payment_status', $request->filter_payment_status);
            });
        }

        if ($request->has('filter_status') && $request->filter_status) {
            $query->where('status', $request->filter_status);
        }

        if ($request->has('filter_date_from') && $request->filter_date_from) {
            $query->whereDate('created_at', '>=', $request->filter_date_from);
        }

        if ($request->has('filter_date_to') && $request->filter_date_to) {
            $query->whereDate('created_at', '<=', $request->filter_date_to);
        }

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('request_number', 'like', "%{$search}%")
                    ->orWhereHas('service', function ($serviceQuery) use ($search) {
                        $serviceQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('purchase', function ($purchaseQuery) use ($search) {
                        $purchaseQuery->where('billing_name', 'like', "%{$search}%")
                            ->orWhere('billing_email', 'like', "%{$search}%")
                            ->orWhere('billing_phone', 'like', "%{$search}%");
                    })
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
            });
        }

        $requests = $query->orderBy('created_at', 'desc')->get();

        $fileName = 'service-requests-' . now()->format('Y-m-d-His') . '.xlsx';

        return Excel::download(new ServiceRequestsExport($requests), $fileName);
    }

    /**
     * Export service requests to PDF
     */
    public function exportPdf(Request $request)
    {
        $query = ServiceRequest::with(['service', 'user', 'purchase']);

        // Apply same filters as index
        if ($request->has('filter_service_id') && $request->filter_service_id) {
            $query->where('service_id', $request->filter_service_id);
        }

        if ($request->has('filter_payment_status') && $request->filter_payment_status) {
            $query->whereHas('purchase', function ($q) use ($request) {
                $q->where('payment_status', $request->filter_payment_status);
            });
        }

        if ($request->has('filter_status') && $request->filter_status) {
            $query->where('status', $request->filter_status);
        }

        if ($request->has('filter_date_from') && $request->filter_date_from) {
            $query->whereDate('created_at', '>=', $request->filter_date_from);
        }

        if ($request->has('filter_date_to') && $request->filter_date_to) {
            $query->whereDate('created_at', '<=', $request->filter_date_to);
        }

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('request_number', 'like', "%{$search}%")
                    ->orWhereHas('service', function ($serviceQuery) use ($search) {
                        $serviceQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('purchase', function ($purchaseQuery) use ($search) {
                        $purchaseQuery->where('billing_name', 'like', "%{$search}%")
                            ->orWhere('billing_email', 'like', "%{$search}%")
                            ->orWhere('billing_phone', 'like', "%{$search}%");
                    })
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
            });
        }

        $requests = $query->orderBy('created_at', 'desc')->get();

        $pdf = Pdf::loadView('admin.service-requests.export-pdf', [
            'requests' => $requests,
        ]);

        $pdf->setPaper('a4', 'landscape');

        // Set options for PDF generation
        $pdf->setOption('isHtml5ParserEnabled', true);
        $pdf->setOption('isRemoteEnabled', false);
        $pdf->setOption('defaultFont', 'DejaVu Sans');
        $pdf->setOption('enableFontSubsetting', false);
        $pdf->setOption('isPhpEnabled', false);
        $pdf->setOption('isJavascriptEnabled', false);
        $pdf->setOption('defaultEncoding', 'UTF-8');

        $fileName = 'service-requests-' . now()->format('Y-m-d-His') . '.pdf';

        return $pdf->download($fileName);
    }

    /**
     * Download courier slips as PDF (2 columns format)
     */
    public function downloadCourierSlip(Request $request)
    {
        // Get service requests based on filters or selected IDs
        $query = ServiceRequest::with([
            'service',
            'user',
            'purchase.billingDistrict',
            'purchase.billingThana'
        ]);

        // Check if specific IDs are selected
        if ($request->has('selected_ids') && !empty($request->selected_ids)) {
            $selectedIds = explode(',', $request->selected_ids);
            $query->whereIn('id', $selectedIds);
        } else {
            // Apply filters if no specific IDs selected
            // Filter by service
            if ($request->has('filter_service_id') && $request->filter_service_id) {
                $query->where('service_id', $request->filter_service_id);
            }

            // Filter by payment status
            if ($request->has('filter_payment_status') && $request->filter_payment_status) {
                $query->whereHas('purchase', function ($q) use ($request) {
                    $q->where('payment_status', $request->filter_payment_status);
                });
            }

            // Filter by request status
            if ($request->has('filter_status') && $request->filter_status) {
                $query->where('status', $request->filter_status);
            }

            // Filter by courier status
            if ($request->has('filter_courier_status') && $request->filter_courier_status) {
                $query->where('courier_status', $request->filter_courier_status);
            }

            // Filter by date range
            if ($request->has('filter_date_from') && $request->filter_date_from) {
                $query->whereDate('created_at', '>=', $request->filter_date_from);
            }

            if ($request->has('filter_date_to') && $request->filter_date_to) {
                $query->whereDate('created_at', '<=', $request->filter_date_to);
            }

            // Apply search
            if ($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('request_number', 'like', "%{$search}%")
                        ->orWhereHas('service', function ($serviceQuery) use ($search) {
                            $serviceQuery->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('purchase', function ($purchaseQuery) use ($search) {
                            $purchaseQuery->where('billing_name', 'like', "%{$search}%")
                                ->orWhere('billing_email', 'like', "%{$search}%")
                                ->orWhere('billing_phone', 'like', "%{$search}%");
                        })
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%")
                                ->orWhere('phone', 'like', "%{$search}%");
                        });
                });
            }
        }

        // Get all requests
        $requests = $query->orderBy('created_at', 'desc')->get();

        // Generate PDF with courier slips (2 columns per row)
        $pdf = Pdf::loadView('admin.service-requests.courier-slip', [
            'requests' => $requests,
        ]);

        // Set paper size and orientation
        $pdf->setPaper('a4', 'portrait');

        // Set options for Bengali font support
        $pdf->setOptions([
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
            'defaultFont' => 'SolaimanLipi',
        ]);

        return $pdf->download('service-requests-courier-slips-' . now()->format('Y-m-d-His') . '.pdf');
    }

    /**
     * Download courier slips as Excel (2 columns format)
     */
    public function downloadCourierSlipExcel(Request $request)
    {
        // Get service requests based on filters or selected IDs
        $query = ServiceRequest::with([
            'service',
            'user',
            'purchase.billingDistrict',
            'purchase.billingThana'
        ]);

        // Check if specific IDs are selected
        if ($request->has('selected_ids') && !empty($request->selected_ids)) {
            $selectedIds = explode(',', $request->selected_ids);
            $query->whereIn('id', $selectedIds);
        } else {
            // Apply filters if no specific IDs selected
            // Filter by service
            if ($request->has('filter_service_id') && $request->filter_service_id) {
                $query->where('service_id', $request->filter_service_id);
            }

            // Filter by payment status
            if ($request->has('filter_payment_status') && $request->filter_payment_status) {
                $query->whereHas('purchase', function ($q) use ($request) {
                    $q->where('payment_status', $request->filter_payment_status);
                });
            }

            // Filter by request status
            if ($request->has('filter_status') && $request->filter_status) {
                $query->where('status', $request->filter_status);
            }

            // Filter by courier status
            if ($request->has('filter_courier_status') && $request->filter_courier_status) {
                $query->where('courier_status', $request->filter_courier_status);
            }

            // Filter by date range
            if ($request->has('filter_date_from') && $request->filter_date_from) {
                $query->whereDate('created_at', '>=', $request->filter_date_from);
            }

            if ($request->has('filter_date_to') && $request->filter_date_to) {
                $query->whereDate('created_at', '<=', $request->filter_date_to);
            }

            // Apply search
            if ($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('request_number', 'like', "%{$search}%")
                        ->orWhereHas('service', function ($serviceQuery) use ($search) {
                            $serviceQuery->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('purchase', function ($purchaseQuery) use ($search) {
                            $purchaseQuery->where('billing_name', 'like', "%{$search}%")
                                ->orWhere('billing_email', 'like', "%{$search}%")
                                ->orWhere('billing_phone', 'like', "%{$search}%");
                        })
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%")
                                ->orWhere('phone', 'like', "%{$search}%");
                        });
                });
            }
        }

        // Get all requests
        $requests = $query->orderBy('created_at', 'desc')->get();

        // Generate Excel with courier slips (2 columns per row)
        return Excel::download(
            new ServiceRequestsCourierSlipsExport($requests),
            'service-requests-courier-slips-' . now()->format('Y-m-d-His') . '.xlsx'
        );
    }

    /**
     * Bulk update courier status for service requests
     */
    public function bulkUpdateCourierStatus(Request $request)
    {
        $request->validate([
            'request_ids' => 'required|array',
            'request_ids.*' => 'required|integer|exists:service_requests,id',
            'courier_status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);

        try {
            $updated = ServiceRequest::whereIn('id', $request->request_ids)
                ->update(['courier_status' => $request->courier_status]);

            return response()->json([
                'success' => true,
                'message' => "Courier status updated for {$updated} service request(s)."
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update courier status: ' . $e->getMessage()
            ], 500);
        }
    }
}

