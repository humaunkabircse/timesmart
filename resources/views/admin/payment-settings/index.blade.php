@extends('layouts.admin')

@section('title', 'Payment Settings')

@section('content')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Payment Settings</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Settings</a></li>
                        <li class="breadcrumb-item active">Payment Settings</li>
                    </ol>
                </div>
            </div>
            <p class="text-muted">Configure SSLCommerz payment gateway settings for handnote checkout.</p>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">SSLCommerz Payment Gateway Configuration</h4>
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

                    <form action="{{ route('admin.payment-settings.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <!-- Enable/Disable Payment Gateway -->
                            <div class="col-md-12 mb-4">
                                <div class="form-check form-switch form-switch-lg">
                                    <input type="hidden" name="sslcommerz_is_enabled" value="0">
                                    <input 
                                        class="form-check-input" 
                                        type="checkbox" 
                                        id="sslcommerz_is_enabled" 
                                        name="sslcommerz_is_enabled" 
                                        value="1"
                                        {{ old('sslcommerz_is_enabled', $settings['sslcommerz_is_enabled'] ?? '0') == '1' ? 'checked' : '' }}
                                    >
                                    <label class="form-check-label" for="sslcommerz_is_enabled">
                                        <strong>Enable SSLCommerz Payment Gateway</strong>
                                    </label>
                                    <small class="form-text text-muted d-block mt-1">
                                        <i class="ri-information-line"></i> Toggle to enable or disable SSLCommerz payment gateway for checkout.
                                    </small>
                                </div>
                            </div>

                            <!-- Sandbox Mode -->
                            <div class="col-md-12 mb-4">
                                <div class="form-check form-switch form-switch-lg">
                                    <input type="hidden" name="sslcommerz_sandbox_mode" value="0">
                                    <input 
                                        class="form-check-input" 
                                        type="checkbox" 
                                        id="sslcommerz_sandbox_mode" 
                                        name="sslcommerz_sandbox_mode" 
                                        value="1"
                                        {{ old('sslcommerz_sandbox_mode', $settings['sslcommerz_sandbox_mode'] ?? '1') == '1' ? 'checked' : '' }}
                                    >
                                    <label class="form-check-label" for="sslcommerz_sandbox_mode">
                                        <strong>Sandbox Mode (Test Mode)</strong>
                                    </label>
                                    <small class="form-text text-muted d-block mt-1">
                                        <i class="ri-information-line"></i> Enable sandbox mode for testing. Disable for live transactions.
                                    </small>
                                </div>
                            </div>

                            <!-- Store ID -->
                            <div class="col-md-6 mb-3">
                                <label for="sslcommerz_store_id" class="form-label">
                                    Store ID <span class="text-danger">*</span>
                                </label>
                                <input
                                    id="sslcommerz_store_id"
                                    name="sslcommerz_store_id"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., yourstoreid"
                                    value="{{ old('sslcommerz_store_id', $settings['sslcommerz_store_id'] ?? '') }}"
                                />
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Your SSLCommerz Store ID provided by SSLCommerz.
                                </small>
                                @error('sslcommerz_store_id')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Store Password -->
                            <div class="col-md-6 mb-3">
                                <label for="sslcommerz_store_password" class="form-label">
                                    Store Password <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input
                                        id="sslcommerz_store_password"
                                        name="sslcommerz_store_password"
                                        type="password"
                                        maxlength="255"
                                        class="form-control"
                                        placeholder="Enter your store password"
                                        value="{{ old('sslcommerz_store_password', $settings['sslcommerz_store_password'] ?? '') }}"
                                    />
                                    <button 
                                        class="btn btn-outline-secondary" 
                                        type="button" 
                                        onclick="togglePasswordVisibility('sslcommerz_store_password')"
                                    >
                                        <i class="ri-eye-line" id="sslcommerz_store_password_icon"></i>
                                    </button>
                                </div>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Your SSLCommerz Store Password. Keep this secure.
                                </small>
                                @error('sslcommerz_store_password')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Currency -->
                            <div class="col-md-6 mb-3">
                                <label for="sslcommerz_currency" class="form-label">
                                    Currency <span class="text-danger">*</span>
                                </label>
                                <select
                                    id="sslcommerz_currency"
                                    name="sslcommerz_currency"
                                    class="form-select"
                                >
                                    <option value="BDT" {{ old('sslcommerz_currency', $settings['sslcommerz_currency'] ?? 'BDT') == 'BDT' ? 'selected' : '' }}>BDT - Bangladeshi Taka</option>
                                    <option value="USD" {{ old('sslcommerz_currency', $settings['sslcommerz_currency'] ?? 'BDT') == 'USD' ? 'selected' : '' }}>USD - US Dollar</option>
                                    <option value="EUR" {{ old('sslcommerz_currency', $settings['sslcommerz_currency'] ?? 'BDT') == 'EUR' ? 'selected' : '' }}>EUR - Euro</option>
                                </select>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Currency code for transactions.
                                </small>
                                @error('sslcommerz_currency')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="alert alert-info mt-4">
                            <h5 class="alert-heading"><i class="ri-information-line me-2"></i>Important Information</h5>
                            <ul class="mb-0">
                                <li>Make sure to test payments in sandbox mode before going live.</li>
                                <li>Store ID and Store Password are provided by SSLCommerz after account registration.</li>
                                <li>Keep your Store Password secure and never share it publicly.</li>
                                <li>For sandbox testing, use SSLCommerz test credentials.</li>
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

@push('scripts')
<script>
function togglePasswordVisibility(inputId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(inputId + '_icon');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('ri-eye-line');
        icon.classList.add('ri-eye-off-line');
    } else {
        input.type = 'password';
        icon.classList.remove('ri-eye-off-line');
        icon.classList.add('ri-eye-line');
    }
}
</script>
@endpush
@endsection

