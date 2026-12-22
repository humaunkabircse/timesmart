@extends('layouts.admin')

@section('title', 'Charge Settings')

@push('styles')
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
@endpush

@section('content')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Charge Settings</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Settings</a></li>
                        <li class="breadcrumb-item active">Charge Settings</li>
                    </ol>
                </div>
            </div>
            <p class="text-muted">Configure payment processing fee and courier charges for orders.</p>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Charge Configuration</h4>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="ri-check-line me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="ri-error-warning-line me-2"></i>
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('admin.charge-settings.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <!-- Payment Processing Fee Section -->
                            <div class="col-12 mb-4">
                                <h5 class="mb-3">
                                    <i class="ri-money-dollar-circle-line me-2"></i>Payment Processing Fee
                                </h5>
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="payment_processing_fee_percent" class="form-label">
                                                    Processing Fee (Percentage) <span class="text-danger">*</span>
                                                </label>
                                                <div class="input-group">
                                                    <input
                                                        id="payment_processing_fee_percent"
                                                        name="payment_processing_fee_percent"
                                                        type="number"
                                                        step="0.01"
                                                        min="0"
                                                        max="100"
                                                        class="form-control"
                                                        placeholder="e.g., 2.5"
                                                        value="{{ old('payment_processing_fee_percent', $settings['payment_processing_fee_percent'] ?? '') }}"
                                                    />
                                                    <span class="input-group-text">%</span>
                                                </div>
                                                <small class="form-text text-muted d-block mt-1">
                                                    <i class="ri-information-line"></i> Percentage of subtotal to charge as payment processing fee. Applied to all orders.
                                                </small>
                                                @error('payment_processing_fee_percent')
                                                    <div class="text-danger small">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Courier Charge Section -->
                            <div class="col-12 mb-4">
                                <h5 class="mb-3">
                                    <i class="ri-truck-line me-2"></i>Courier Charge Settings
                                </h5>
                                <div class="alert alert-info">
                                    <i class="ri-information-line me-2"></i>
                                    <strong>Note:</strong> Courier charges are only applied to physical products:
                                    <ul class="mb-0 mt-2">
                                        <li>Books from course subjects</li>
                                        <li>Print copy handnotes</li>
                                    </ul>
                                </div>

                                <!-- Inside Dhaka Area Selection -->
                                <div class="card bg-light mb-4">
                                    <div class="card-body">
                                        <h6 class="mb-3">
                                            <i class="ri-map-pin-line me-2"></i>Inside Dhaka Area Configuration
                                        </h6>
                                        <div class="mb-3">
                                            <label for="inside_dhaka_thanas" class="form-label">
                                                Select Thanas for Inside Dhaka <span class="text-danger">*</span>
                                            </label>
                                            <select
                                                id="inside_dhaka_thanas"
                                                name="inside_dhaka_thanas[]"
                                                class="form-control"
                                                multiple="multiple"
                                            >
                                                @foreach($thanas as $thana)
                                                    <option value="{{ $thana->id }}"
                                                        {{ in_array($thana->id, old('inside_dhaka_thanas', $selectedInsideDhakaThanas ?? [])) ? 'selected' : '' }}
                                                    >
                                                        {{ $thana->name }} 
                                                        @if($thana->district)
                                                            ({{ $thana->district->name }})
                                                        @endif
                                                    </option>
                                                @endforeach
                                            </select>
                                            <small class="form-text text-muted d-block mt-1">
                                                <i class="ri-information-line"></i> Search and select multiple thanas. All selected thanas will be considered as "Inside Dhaka" area.
                                            </small>
                                            @error('inside_dhaka_thanas')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- Inside Dhaka Settings -->
                                <div class="card bg-light mb-4">
                                    <div class="card-body">
                                        <h6 class="mb-3">
                                            <i class="ri-building-line me-2"></i>Inside Dhaka Courier Charges
                                        </h6>
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <label for="inside_dhaka_minimum_quantity" class="form-label">
                                                    Minimum Quantity (Free) <span class="text-danger">*</span>
                                                </label>
                                                <input
                                                    id="inside_dhaka_minimum_quantity"
                                                    name="inside_dhaka_minimum_quantity"
                                                    type="number"
                                                    min="0"
                                                    class="form-control"
                                                    placeholder="e.g., 2"
                                                    value="{{ old('inside_dhaka_minimum_quantity', $settings['inside_dhaka_minimum_quantity'] ?? '') }}"
                                                />
                                                <small class="form-text text-muted d-block mt-1">
                                                    <i class="ri-information-line"></i> Number of books/handnotes included in minimum charge for Inside Dhaka.
                                                </small>
                                                @error('inside_dhaka_minimum_quantity')
                                                    <div class="text-danger small">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-4 mb-3">
                                                <label for="inside_dhaka_minimum_amount" class="form-label">
                                                    Minimum Charge Amount (BDT) <span class="text-danger">*</span>
                                                </label>
                                                <div class="input-group">
                                                    <span class="input-group-text">৳</span>
                                                    <input
                                                        id="inside_dhaka_minimum_amount"
                                                        name="inside_dhaka_minimum_amount"
                                                        type="number"
                                                        step="0.01"
                                                        min="0"
                                                        class="form-control"
                                                        placeholder="e.g., 50.00"
                                                        value="{{ old('inside_dhaka_minimum_amount', $settings['inside_dhaka_minimum_amount'] ?? '') }}"
                                                    />
                                                </div>
                                                <small class="form-text text-muted d-block mt-1">
                                                    <i class="ri-information-line"></i> Fixed charge for up to the minimum quantity (Inside Dhaka).
                                                </small>
                                                @error('inside_dhaka_minimum_amount')
                                                    <div class="text-danger small">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-4 mb-3">
                                                <label for="inside_dhaka_per_item" class="form-label">
                                                    Additional Charge Per Item (BDT) <span class="text-danger">*</span>
                                                </label>
                                                <div class="input-group">
                                                    <span class="input-group-text">৳</span>
                                                    <input
                                                        id="inside_dhaka_per_item"
                                                        name="inside_dhaka_per_item"
                                                        type="number"
                                                        step="0.01"
                                                        min="0"
                                                        class="form-control"
                                                        placeholder="e.g., 20.00"
                                                        value="{{ old('inside_dhaka_per_item', $settings['inside_dhaka_per_item'] ?? '') }}"
                                                    />
                                                </div>
                                                <small class="form-text text-muted d-block mt-1">
                                                    <i class="ri-information-line"></i> Additional charge per item beyond minimum (Inside Dhaka).
                                                </small>
                                                @error('inside_dhaka_per_item')
                                                    <div class="text-danger small">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Outside Dhaka Settings -->
                                <div class="card bg-light mb-4">
                                    <div class="card-body">
                                        <h6 class="mb-3">
                                            <i class="ri-map-pin-3-line me-2"></i>Outside Dhaka Courier Charges
                                        </h6>
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <label for="outside_dhaka_minimum_quantity" class="form-label">
                                                    Minimum Quantity (Free) <span class="text-danger">*</span>
                                                </label>
                                                <input
                                                    id="outside_dhaka_minimum_quantity"
                                                    name="outside_dhaka_minimum_quantity"
                                                    type="number"
                                                    min="0"
                                                    class="form-control"
                                                    placeholder="e.g., 2"
                                                    value="{{ old('outside_dhaka_minimum_quantity', $settings['outside_dhaka_minimum_quantity'] ?? '') }}"
                                                />
                                                <small class="form-text text-muted d-block mt-1">
                                                    <i class="ri-information-line"></i> Number of books/handnotes included in minimum charge for Outside Dhaka.
                                                </small>
                                                @error('outside_dhaka_minimum_quantity')
                                                    <div class="text-danger small">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-4 mb-3">
                                                <label for="outside_dhaka_minimum_amount" class="form-label">
                                                    Minimum Charge Amount (BDT) <span class="text-danger">*</span>
                                                </label>
                                                <div class="input-group">
                                                    <span class="input-group-text">৳</span>
                                                    <input
                                                        id="outside_dhaka_minimum_amount"
                                                        name="outside_dhaka_minimum_amount"
                                                        type="number"
                                                        step="0.01"
                                                        min="0"
                                                        class="form-control"
                                                        placeholder="e.g., 80.00"
                                                        value="{{ old('outside_dhaka_minimum_amount', $settings['outside_dhaka_minimum_amount'] ?? '') }}"
                                                    />
                                                </div>
                                                <small class="form-text text-muted d-block mt-1">
                                                    <i class="ri-information-line"></i> Fixed charge for up to the minimum quantity (Outside Dhaka).
                                                </small>
                                                @error('outside_dhaka_minimum_amount')
                                                    <div class="text-danger small">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-4 mb-3">
                                                <label for="outside_dhaka_per_item" class="form-label">
                                                    Additional Charge Per Item (BDT) <span class="text-danger">*</span>
                                                </label>
                                                <div class="input-group">
                                                    <span class="input-group-text">৳</span>
                                                    <input
                                                        id="outside_dhaka_per_item"
                                                        name="outside_dhaka_per_item"
                                                        type="number"
                                                        step="0.01"
                                                        min="0"
                                                        class="form-control"
                                                        placeholder="e.g., 30.00"
                                                        value="{{ old('outside_dhaka_per_item', $settings['outside_dhaka_per_item'] ?? '') }}"
                                                    />
                                                </div>
                                                <small class="form-text text-muted d-block mt-1">
                                                    <i class="ri-information-line"></i> Additional charge per item beyond minimum (Outside Dhaka).
                                                </small>
                                                @error('outside_dhaka_per_item')
                                                    <div class="text-danger small">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="alert alert-warning mt-3">
                                    <h6 class="alert-heading"><i class="ri-calculator-line me-2"></i>Calculation Example</h6>
                                    <p class="mb-0">
                                        <strong>Inside Dhaka:</strong> If minimum quantity is <strong>2</strong>, minimum amount is <strong>৳50</strong>, and per item is <strong>৳20</strong>:<br>
                                        • 1-2 items: <strong>৳50</strong> (minimum charge)<br>
                                        • 3 items: <strong>৳70</strong> (50 + 20)<br>
                                        • 4 items: <strong>৳90</strong> (50 + 20×2)<br><br>
                                        <strong>Outside Dhaka:</strong> If minimum quantity is <strong>2</strong>, minimum amount is <strong>৳80</strong>, and per item is <strong>৳30</strong>:<br>
                                        • 1-2 items: <strong>৳80</strong> (minimum charge)<br>
                                        • 3 items: <strong>৳110</strong> (80 + 30)<br>
                                        • 4 items: <strong>৳140</strong> (80 + 30×2)
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info mt-4">
                            <h5 class="alert-heading"><i class="ri-information-line me-2"></i>Important Information</h5>
                            <ul class="mb-0">
                                <li>Payment processing fee is calculated as a percentage of the subtotal and applied to all orders.</li>
                                <li>Courier charges are only applied to physical products (books from subjects and print copy handnotes).</li>
                                <li>All charges are automatically added to the invoice and included in the total payment amount.</li>
                                <li>Leave fields empty to disable that particular charge.</li>
                            </ul>
                        </div>

                        <div class="mt-4 pt-3 border-top">
                            <button type="submit" class="btn btn-primary">
                                <i class="ri-save-line me-1"></i> Update Settings
                            </button>
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                                <i class="ri-close-line me-1"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    // Initialize Select2 for Inside Dhaka Thanas
    $('#inside_dhaka_thanas').select2({
        theme: 'bootstrap-5',
        placeholder: 'Search and select thanas...',
        allowClear: false,
        width: '100%',
        closeOnSelect: false,
        multiple: true
    });
});
</script>
@endpush
