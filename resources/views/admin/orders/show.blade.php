@extends('layouts.admin')

@section('title', 'Order Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Order Details</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item">
                            <a href="{{ isset($orderType) && $orderType === 'enrollment' ? route('admin.orders.admissions') : route('admin.orders.books') }}">
                                {{ isset($orderType) && $orderType === 'enrollment' ? 'Admission Orders' : 'Book Orders' }}
                            </a>
                        </li>
                        <li class="breadcrumb-item active">Details</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Order Information</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tbody>
                                @if(isset($orderType) && $orderType === 'enrollment')
                                    <tr>
                                        <th width="200px">Invoice Number</th>
                                        <td><strong>{{ $order->purchase ? $order->purchase->invoice_number : 'N/A' }}</strong></td>
                                    </tr>
                                    <tr>
                                        <th>Enrollment Date</th>
                                        <td>{{ $order->enrolled_at->format('F d, Y h:i A') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Order Type</th>
                                        <td><span class="badge bg-success">Admission</span></td>
                                    </tr>
                                    <tr>
                                        <th>Course</th>
                                        <td>{{ $order->course ? $order->course->title : 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Batch</th>
                                        <td>{{ $order->batch ? $order->batch->name : 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Admission Status</th>
                                        <td>
                                            @if($order->admission_status === 'active')
                                                <span class="badge bg-success">Active</span>
                                            @elseif($order->admission_status === 'payment_pending')
                                                <span class="badge bg-warning">Payment Pending</span>
                                            @elseif($order->admission_status === 'payment_incomplete')
                                                <span class="badge bg-danger">Payment Incomplete</span>
                                            @else
                                                <span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', $order->admission_status)) }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @else
                                    <tr>
                                        <th width="200px">Invoice Number</th>
                                        <td><strong>{{ $order->invoice_number }}</strong></td>
                                    </tr>
                                    <tr>
                                        <th>Order Date</th>
                                        <td>{{ $order->purchased_at->format('F d, Y h:i A') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Item Type</th>
                                        <td>
                                            @if($order->item_type == 'course')
                                                <span class="badge bg-primary">Course</span>
                                            @elseif($order->item_type == 'handnote')
                                                <span class="badge bg-info">Handnote</span>
                                            @else
                                                <span class="badge bg-warning">{{ ucfirst($order->item_type) }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Item Title</th>
                                        <td>{{ $order->item_title }}</td>
                                    </tr>
                                @endif
                                <tr>
                                    <th>Payment Method</th>
                                    <td>
                                        @if(isset($orderType) && $orderType === 'enrollment')
                                            {{ $order->purchase ? ($order->purchase->payment_method ?? 'N/A') : 'N/A' }}
                                        @else
                                            {{ $order->payment_method ?? 'N/A' }}
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Payment Status</th>
                                    <td>
                                        @if(isset($orderType) && $orderType === 'enrollment')
                                            @if($order->payment_status == 'completed')
                                                <span class="badge bg-success">Completed</span>
                                            @elseif($order->payment_status == 'pending')
                                                <span class="badge bg-warning">Pending</span>
                                            @elseif($order->payment_status == 'failed' || $order->payment_status == 'incomplete')
                                                <span class="badge bg-danger">{{ ucfirst($order->payment_status) }}</span>
                                            @else
                                                <span class="badge bg-secondary">{{ ucfirst($order->payment_status) }}</span>
                                            @endif
                                        @else
                                            @if($order->payment_status == 'completed')
                                                <span class="badge bg-success">Completed</span>
                                            @elseif($order->payment_status == 'pending')
                                                <span class="badge bg-warning">Pending</span>
                                            @elseif($order->payment_status == 'failed')
                                                <span class="badge bg-danger">Failed</span>
                                            @elseif($order->payment_status == 'refunded')
                                                <span class="badge bg-secondary">Refunded</span>
                                            @else
                                                <span class="badge bg-secondary">{{ ucfirst($order->payment_status) }}</span>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                                @if(!isset($orderType) || $orderType !== 'enrollment')
                                <tr>
                                    <th>Order Status</th>
                                    <td>
                                        @if($order->status == 'completed')
                                            <span class="badge bg-success">Completed</span>
                                        @elseif($order->status == 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif($order->status == 'processing')
                                            <span class="badge bg-info">Processing</span>
                                        @elseif($order->status == 'cancelled')
                                            <span class="badge bg-danger">Cancelled</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($order->status) }}</span>
                                        @endif
                                    </td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>

                    @if((!isset($orderType) || $orderType !== 'enrollment') && $order->purchaseItems && count($order->purchaseItems) > 0)
                    <div class="mt-4">
                        <h5 class="mb-3">Order Items</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Item</th>
                                        <th>Type</th>
                                        <th>Quantity</th>
                                        <th>Book Version</th>
                                        <th>Item Price</th>
                                        <th>Book Price</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->purchaseItems as $purchaseItem)
                                    <tr>
                                        <td>{{ $purchaseItem->item_title ?? 'N/A' }}</td>
                                        <td>
                                            @if($purchaseItem->isHandnote())
                                                <span class="badge bg-info">Handnote</span>
                                            @elseif($purchaseItem->isCourseSubject())
                                                <span class="badge bg-primary">Course Subject</span>
                                            @else
                                                {{ ucfirst(str_replace('_', ' ', $purchaseItem->item_type)) }}
                                            @endif
                                        </td>
                                        <td>{{ $purchaseItem->quantity }}</td>
                                        <td>
                                            @if($purchaseItem->book && $purchaseItem->book->book_version)
                                                <span class="badge bg-info">
                                                    {{ ucfirst(str_replace('_', ' ', $purchaseItem->book->book_version)) }}
                                                </span>
                                                @if($purchaseItem->book->isPrintCopy())
                                                    <span class="badge bg-success ms-1">Print Copy</span>
                                                @elseif($purchaseItem->book->isSoftCopy())
                                                    <span class="badge bg-warning ms-1">Soft Copy</span>
                                                @endif
                                            @else
                                                <span class="text-muted">No Book</span>
                                            @endif
                                        </td>
                                        <td>৳{{ number_format($purchaseItem->price, 2) }}</td>
                                        <td>
                                            @if($purchaseItem->book && $purchaseItem->book->hasPrice())
                                                ৳{{ number_format($purchaseItem->book->book_price, 2) }}
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td><strong>৳{{ number_format($purchaseItem->subtotal, 2) }}</strong></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif

                    @if(isset($orderType) && $orderType === 'enrollment' && $order->enrollmentSubjects && count($order->enrollmentSubjects) > 0)
                    <div class="mt-4">
                        <h5 class="mb-3">Enrolled Subjects</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Subject Name</th>
                                        <th>Book Version</th>
                                        <th>Price Paid</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->enrollmentSubjects as $enrollmentSubject)
                                    <tr>
                                        <td>{{ $enrollmentSubject->subject->name ?? 'N/A' }}</td>
                                        <td>{{ ucfirst(str_replace('_', ' ', $enrollmentSubject->selected_book_version ?? 'N/A')) }}</td>
                                        <td><strong>৳{{ number_format($enrollmentSubject->price_paid, 2) }}</strong></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Customer Information</h5>
                </div>
                <div class="card-body">
                    @if($order->user)
                        <table class="table table-borderless">
                            <tbody>
                                <tr>
                                    <th>Name</th>
                                    <td>{{ $order->user->name }}</td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td>{{ $order->user->email }}</td>
                                </tr>
                                <tr>
                                    <th>Phone</th>
                                    <td>{{ $order->user->phone ?? 'N/A' }}</td>
                                </tr>
                            </tbody>
                        </table>
                        <a href="{{ route('admin.users.edit', $order->user->id) }}" class="btn btn-sm btn-primary">
                            <i class="ri-user-line me-1"></i> View Customer Profile
                        </a>
                    @else
                        <p class="text-muted">Customer information not available</p>
                    @endif
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Payment Summary</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tbody>
                            @if(isset($orderType) && $orderType === 'enrollment')
                                <tr class="border-top">
                                    <th><strong>Total Amount</strong></th>
                                    <td class="text-end"><strong>৳{{ number_format($order->total_price, 2) }}</strong></td>
                                </tr>
                                @if($order->purchase)
                                <tr>
                                    <th>Subtotal</th>
                                    <td class="text-end">৳{{ number_format($order->purchase->subtotal, 2) }}</td>
                                </tr>
                                <tr>
                                    <th>Discount</th>
                                    <td class="text-end text-danger">-৳{{ number_format($order->purchase->discount, 2) }}</td>
                                </tr>
                                <tr>
                                    <th>Tax</th>
                                    <td class="text-end">৳{{ number_format($order->purchase->tax, 2) }}</td>
                                </tr>
                                @if($order->purchase->payment_processing_fee > 0)
                                <tr>
                                    <th>Payment Processing Fee</th>
                                    <td class="text-end">৳{{ number_format($order->purchase->payment_processing_fee, 2) }}</td>
                                </tr>
                                @endif
                                @if($order->purchase->courier_charge > 0)
                                <tr>
                                    <th>Courier Charge</th>
                                    <td class="text-end">৳{{ number_format($order->purchase->courier_charge, 2) }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <th>Purchase Total</th>
                                    <td class="text-end">৳{{ number_format($order->purchase->total, 2) }}</td>
                                </tr>
                                @endif
                            @else
                                <tr>
                                    <th>Subtotal</th>
                                    <td class="text-end">৳{{ number_format($order->subtotal, 2) }}</td>
                                </tr>
                                <tr>
                                    <th>Discount</th>
                                    <td class="text-end text-danger">-৳{{ number_format($order->discount, 2) }}</td>
                                </tr>
                                <tr>
                                    <th>Tax</th>
                                    <td class="text-end">৳{{ number_format($order->tax, 2) }}</td>
                                </tr>
                                @if($order->payment_processing_fee > 0)
                                <tr>
                                    <th>Payment Processing Fee</th>
                                    <td class="text-end">৳{{ number_format($order->payment_processing_fee, 2) }}</td>
                                </tr>
                                @endif
                                @if($order->courier_charge > 0)
                                <tr>
                                    <th>Courier Charge</th>
                                    <td class="text-end">৳{{ number_format($order->courier_charge, 2) }}</td>
                                </tr>
                                @endif
                                <tr class="border-top">
                                    <th><strong>Total</strong></th>
                                    <td class="text-end"><strong>৳{{ number_format($order->total, 2) }}</strong></td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            @if($order->enrollments && count($order->enrollments) > 0)
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Enrollments</h5>
                </div>
                <div class="card-body">
                    @foreach($order->enrollments as $enrollment)
                        <div class="mb-3">
                            <strong>{{ $enrollment->course->title ?? 'N/A' }}</strong><br>
                            <small class="text-muted">Batch: {{ $enrollment->batch->name ?? 'N/A' }}</small><br>
                            <span class="badge bg-{{ $enrollment->status == 'active' ? 'success' : 'secondary' }}">
                                {{ ucfirst($enrollment->status) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            @php
                // Use needsShipping from controller, or check if order has print_copy handnotes
                $showShipping = $needsShipping ?? false;
                if (!isset($needsShipping) && isset($orderType) && $orderType === 'purchase') {
                    // Fallback check: look for print_copy items using relational structure
                    foreach ($order->purchaseItems as $purchaseItem) {
                        if ($purchaseItem->book && $purchaseItem->book->isPrintCopy()) {
                            $showShipping = true;
                            break;
                        }
                    }
                }
            @endphp

            @if($showShipping)
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Shipping Status</h5>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="ri-check-line me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="ri-error-warning-line me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('admin.orders.update-shipping-status', ['id' => $order->id, 'order_type' => isset($orderType) && $orderType === 'enrollment' ? 'enrollment' : 'purchase']) }}" method="POST" class="mb-3">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="order_type" value="{{ isset($orderType) && $orderType === 'enrollment' ? 'enrollment' : 'purchase' }}">
                        <div class="mb-3">
                            <label for="shipping_status" class="form-label">Current Status</label>
                            <select name="shipping_status" id="shipping_status" class="form-select">
                                <option value="pending" {{ ($order->shipping_status ?? null) == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="processing" {{ ($order->shipping_status ?? null) == 'processing' ? 'selected' : '' }}>Processing</option>
                                <option value="shipped" {{ ($order->shipping_status ?? null) == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                <option value="delivered" {{ ($order->shipping_status ?? null) == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                <option value="cancelled" {{ ($order->shipping_status ?? null) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="ri-save-line me-1"></i> Update Status
                        </button>
                    </form>

                    <div class="mt-3">
                        <strong>Current Status:</strong>
                        @if(($order->shipping_status ?? null) == 'pending')
                            <span class="badge bg-warning">Pending</span>
                        @elseif(($order->shipping_status ?? null) == 'processing')
                            <span class="badge bg-info">Processing</span>
                        @elseif(($order->shipping_status ?? null) == 'shipped')
                            <span class="badge bg-primary">Shipped</span>
                        @elseif(($order->shipping_status ?? null) == 'delivered')
                            <span class="badge bg-success">Delivered</span>
                        @elseif(($order->shipping_status ?? null) == 'cancelled')
                            <span class="badge bg-danger">Cancelled</span>
                        @else
                            <span class="badge bg-secondary">Not Set</span>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    @php
        // Use needsShipping for courier slip as well
        $showCourierSlip = $needsShipping ?? false;
        if (!isset($needsShipping) && isset($orderType) && $orderType === 'purchase') {
            // Fallback check: look for print_copy items using relational structure
            foreach ($order->purchaseItems as $purchaseItem) {
                if ($purchaseItem->book && $purchaseItem->book->isPrintCopy()) {
                    $showCourierSlip = true;
                    break;
                }
            }
        }
    @endphp

    @if($showCourierSlip)
    <!-- Courier Slip Section -->
    <div class="row mt-3">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Courier Slip</h5>
                </div>
                <div class="card-body">
                    @if($order->courier_slip)
                        <div class="mb-3">
                            <h6 class="mb-2">Uploaded Courier Slip</h6>
                            <div class="d-flex gap-2 align-items-center mb-3">
                                <a href="{{ Storage::url($order->courier_slip) }}" target="_blank" class="btn btn-sm btn-primary">
                                    <i class="ri-eye-line me-1"></i> View Courier Slip
                                </a>
                                <a href="{{ Storage::url($order->courier_slip) }}" download class="btn btn-sm btn-info">
                                    <i class="ri-download-line me-1"></i> Download
                                </a>
                                <form action="{{ route('admin.orders.delete-courier-slip', ['id' => $order->id, 'order_type' => isset($orderType) && $orderType === 'enrollment' ? 'enrollment' : 'purchase']) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this courier slip?');">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="order_type" value="{{ isset($orderType) && $orderType === 'enrollment' ? 'enrollment' : 'purchase' }}">
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="ri-delete-bin-line me-1"></i> Delete
                                    </button>
                                </form>
                            </div>
                            <div class="border rounded p-3 bg-light">
                                @php
                                    $fileExtension = strtolower(pathinfo($order->courier_slip, PATHINFO_EXTENSION));
                                @endphp
                                @if(in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                    <div class="text-center">
                                        <img src="{{ Storage::url($order->courier_slip) }}" alt="Courier Slip" class="img-thumbnail img-fluid" style="max-height: 500px; max-width: 100%; object-fit: contain;">
                                    </div>
                                @else
                                    <div class="text-center p-4">
                                        <i class="ri-file-pdf-line" style="font-size: 48px; color: #dc3545;"></i>
                                        <p class="mt-2 mb-0">PDF File</p>
                                        <a href="{{ Storage::url($order->courier_slip) }}" target="_blank" class="btn btn-sm btn-primary mt-2">
                                            <i class="ri-external-link-line me-1"></i> Open PDF
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <hr>
                        <h6 class="mb-2">Upload New Courier Slip</h6>
                        <p class="text-muted small">Uploading a new courier slip will replace the existing one and automatically set shipping status to "Shipped".</p>
                    @else
                        <p class="text-muted mb-3">No courier slip uploaded yet.</p>
                    @endif

                    <form action="{{ route('admin.orders.upload-courier-slip', ['id' => $order->id, 'order_type' => isset($orderType) && $orderType === 'enrollment' ? 'enrollment' : 'purchase']) }}" method="POST" enctype="multipart/form-data" id="courierSlipForm">
                        <input type="hidden" name="order_type" value="{{ isset($orderType) && $orderType === 'enrollment' ? 'enrollment' : 'purchase' }}">
                        @csrf
                        <input type="hidden" name="cropped_image" id="cropped_image_input">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="courier_slip" class="form-label">Courier Slip File</label>
                                    <input type="file" class="form-control @error('courier_slip') is-invalid @enderror" id="courier_slip" name="courier_slip" accept="image/*,application/pdf">
                                    <small class="form-text text-muted">Accepted formats: JPG, JPEG, PNG, PDF. Images will be cropped and compressed to 1-2 MB.</small>
                                    @error('courier_slip')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    @error('cropped_image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div id="image_preview_section" class="mb-3" style="display: none;">
                                    <label class="form-label">Preview</label>
                                    <div class="border rounded p-2 bg-light">
                                        <img id="image_preview" src="" alt="Preview" class="img-thumbnail" style="max-height: 200px; max-width: 100%;">
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-secondary mt-2" id="change_image_btn">
                                        <i class="ri-image-line me-1"></i> Change Image
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary" id="submit_btn">
                                    <i class="ri-upload-cloud-line me-1"></i> {{ $order->courier_slip ? 'Replace Courier Slip' : 'Upload Courier Slip' }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="row mt-3">
        <div class="col-12">
            <a href="{{ isset($orderType) && $orderType === 'enrollment' ? route('admin.orders.admissions') : route('admin.orders.books') }}" class="btn btn-secondary">
                <i class="ri-arrow-left-line me-1"></i> Back to {{ isset($orderType) && $orderType === 'enrollment' ? 'Admission Orders' : 'Book Orders' }}
            </a>
        </div>
    </div>
</div>

<!-- Courier Slip Image Cropper Modal -->
<div class="modal fade" id="courierSlipCropperModal" tabindex="-1" aria-labelledby="courierSlipCropperModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="courierSlipCropperModalLabel">Crop Courier Slip Image</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <img id="courier_slip_cropper_image" src="" alt="Courier Slip to crop" style="max-width: 100%; max-height: 500px;">
                </div>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="reset_cropper_btn">Reset</button>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="apply_crop_btn">Apply Crop & Upload</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="{{ asset('admin-assets/js/vendor/cropper.min.js') }}"></script>
<script>
$(document).ready(function() {
    let courierSlipCropper = null;
    let currentImageSrc = null;
    const $courierSlipInput = $('#courier_slip');
    const $croppedImageInput = $('#cropped_image_input');
    const $imagePreview = $('#image_preview');
    const $imagePreviewSection = $('#image_preview_section');
    const $changeImageBtn = $('#change_image_btn');
    const $courierSlipCropperImage = $('#courier_slip_cropper_image');
    const $courierSlipCropperModal = $('#courierSlipCropperModal');
    const $resetCropperBtn = $('#reset_cropper_btn');
    const $applyCropBtn = $('#apply_crop_btn');
    const $courierSlipForm = $('#courierSlipForm');
    const $submitBtn = $('#submit_btn');
    
    let courierSlipModal = null;
    if ($courierSlipCropperModal.length) {
        courierSlipModal = new bootstrap.Modal($courierSlipCropperModal[0]);
    }

    // Handle file input change
    $courierSlipInput.on('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;

        // Check if PDF
        if (file.type === 'application/pdf') {
            // For PDF, submit directly
            $croppedImageInput.val('');
            $imagePreviewSection.hide();
            return;
        }

        // For images, show cropper
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                currentImageSrc = e.target.result;
                openCourierSlipCropperModal(currentImageSrc);
            };
            reader.readAsDataURL(file);
        }
    });

    // Handle change image button
    $changeImageBtn.on('click', function() {
        $courierSlipInput.click();
    });

    // Open cropper modal
    function openCourierSlipCropperModal(imageSrc) {
        currentImageSrc = imageSrc;
        if (courierSlipModal) {
            courierSlipModal.show();
        }
    }

    // Initialize cropper when modal is shown
    $courierSlipCropperModal.on('shown.bs.modal', function() {
        if (currentImageSrc) {
            setTimeout(function() {
                initCourierSlipCropper(currentImageSrc);
            }, 100);
        }
    });

    // Initialize CropperJS (free size - no aspect ratio)
    function initCourierSlipCropper(imageSrc) {
        destroyCourierSlipCropper();
        
        if ($courierSlipCropperImage.length === 0) {
            return;
        }
        
        $courierSlipCropperImage.attr('src', imageSrc);
        
        $courierSlipCropperImage.off('load').on('load', function() {
            try {
                $courierSlipCropperImage.cropper({
                    aspectRatio: NaN, // Free size - no fixed aspect ratio
                    viewMode: 1,
                    dragMode: 'move',
                    autoCropArea: 0.8,
                    restore: false,
                    guides: true,
                    center: true,
                    highlight: false,
                    cropBoxMovable: true,
                    cropBoxResizable: true,
                    toggleable: false,
                    responsive: true,
                });
                
                courierSlipCropper = $courierSlipCropperImage.data('cropper');
            } catch (error) {
                console.error('Error initializing image cropper:', error);
                alert('Error initializing image cropper: ' + error.message);
            }
        });
        
        $courierSlipCropperImage.off('error').on('error', function() {
            alert('Error loading image. Please try again.');
        });
        
        const cropperImageEl = $courierSlipCropperImage[0];
        if (cropperImageEl.complete && cropperImageEl.naturalWidth > 0) {
            $courierSlipCropperImage.trigger('load');
        }
    }

    // Destroy cropper
    function destroyCourierSlipCropper() {
        if (courierSlipCropper) {
            courierSlipCropper.destroy();
            courierSlipCropper = null;
        }
    }

    // Reset cropper
    $resetCropperBtn.on('click', function() {
        if (courierSlipCropper && currentImageSrc) {
            courierSlipCropper.reset();
        }
    });

    // Apply crop and compress
    $applyCropBtn.on('click', function() {
        if (!courierSlipCropper) {
            alert('Please wait for the cropper to initialize.');
            return;
        }

        try {
            // Get cropped canvas
            const canvas = courierSlipCropper.getCroppedCanvas({
                imageSmoothingEnabled: true,
                imageSmoothingQuality: 'high',
            });

            if (!canvas) {
                alert('Failed to crop image. Please try again.');
                return;
            }

            // Compress image to keep it under 1-2 MB
            compressAndSetImage(canvas);
        } catch (error) {
            console.error('Error cropping image:', error);
            alert('Error cropping image: ' + error.message);
        }
    });

    // Compress image function
    function compressAndSetImage(canvas) {
        let quality = 0.9;
        let dataURL = canvas.toDataURL('image/jpeg', quality);
        let fileSize = getBase64FileSize(dataURL);

        // If file is larger than 1.5 MB, reduce quality
        while (fileSize > 1.5 * 1024 * 1024 && quality > 0.1) {
            quality -= 0.1;
            dataURL = canvas.toDataURL('image/jpeg', quality);
            fileSize = getBase64FileSize(dataURL);
        }

        // If still too large, reduce canvas size
        if (fileSize > 2 * 1024 * 1024) {
            let scale = 0.9;
            while (fileSize > 1.5 * 1024 * 1024 && scale > 0.3) {
                const newWidth = Math.floor(canvas.width * scale);
                const newHeight = Math.floor(canvas.height * scale);
                const resizedCanvas = document.createElement('canvas');
                resizedCanvas.width = newWidth;
                resizedCanvas.height = newHeight;
                const ctx = resizedCanvas.getContext('2d');
                ctx.drawImage(canvas, 0, 0, newWidth, newHeight);
                
                dataURL = resizedCanvas.toDataURL('image/jpeg', 0.85);
                fileSize = getBase64FileSize(dataURL);
                scale -= 0.1;
            }
        }

        // Set the cropped image data
        $croppedImageInput.val(dataURL);
        $imagePreview.attr('src', dataURL);
        $imagePreviewSection.show();
        
        // Hide modal
        if (courierSlipModal) {
            courierSlipModal.hide();
        }

        // Clear file input (we'll use cropped image instead)
        $courierSlipInput.val('');
    }

    // Get base64 file size
    function getBase64FileSize(base64String) {
        const base64Length = base64String.length - (base64String.indexOf(',') + 1);
        const padding = (base64String.match(/=/g) || []).length;
        return (base64Length * 3) / 4 - padding;
    }

    // Clean up when modal is hidden
    $courierSlipCropperModal.on('hidden.bs.modal', function() {
        destroyCourierSlipCropper();
    });

    // Handle form submission
    $courierSlipForm.on('submit', function(e) {
        const fileInput = $courierSlipInput[0];
        const croppedImage = $croppedImageInput.val();

        // If no file and no cropped image, prevent submission
        if (!fileInput.files[0] && !croppedImage) {
            e.preventDefault();
            alert('Please select a file or crop an image.');
            return false;
        }

        // If PDF, allow direct upload
        if (fileInput.files[0] && fileInput.files[0].type === 'application/pdf') {
            return true;
        }

        // If image was cropped, ensure cropped image is set
        if (fileInput.files[0] && fileInput.files[0].type.startsWith('image/') && !croppedImage) {
            e.preventDefault();
            alert('Please crop the image before uploading.');
            return false;
        }
    });
});
</script>
@endpush
@endsection








