@extends('layouts.admin')

@section('title', 'Custom Video Lecture Order')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Custom Video Lecture Order</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                            <li class="breadcrumb-item active">Custom Video Lecture Order</li>
                        </ol>
                    </div>
                </div>
                <p class="text-muted">Create custom video lecture orders manually.</p>
            </div>
        </div>

        <form id="customVideoLectureOrderForm">
            @csrf
            <div class="row">
                <div class="col-lg-8">
                    <div class="card mb-3">
                        <div class="card-header">
                            <h4 class="card-title mb-0">
                                <i class="ri-user-line me-1"></i> Customer Information
                            </h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="billing_name" class="form-label">
                                        Full Name <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" id="billing_name" name="billing_name" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="billing_phone" class="form-label">
                                        Mobile Number <span class="text-danger">*</span>
                                    </label>
                                    <input type="tel" class="form-control" id="billing_phone" name="billing_phone"
                                        pattern="01[3-9][0-9]{8}" maxlength="11" required>
                                    <small class="text-muted">Format: 01XXXXXXXXX</small>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="billing_email" class="form-label">
                                        Email <span class="text-muted">(Optional)</span>
                                    </label>
                                    <input type="email" class="form-control" id="billing_email" name="billing_email">
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label for="billing_street" class="form-label">
                                        Address <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" id="billing_street" name="billing_street"
                                        required>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="billing_division_id" class="form-label">
                                        Division <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select" id="billing_division_id" name="billing_division_id"
                                        required>
                                        <option value="">Select Division</option>
                                        @foreach($divisions as $division)
                                            <option value="{{ $division->id }}">{{ $division->name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="billing_district_id" class="form-label">
                                        District <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select" id="billing_district_id" name="billing_district_id" required
                                        disabled>
                                        <option value="">Select District</option>
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="billing_thana_id" class="form-label">
                                        Thana <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select" id="billing_thana_id" name="billing_thana_id" required
                                        disabled>
                                        <option value="">Select Thana</option>
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="billing_post" class="form-label">
                                        Post Code <span class="text-muted">(Optional)</span>
                                    </label>
                                    <input type="text" class="form-control" id="billing_post" name="billing_post">
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label for="additional_note" class="form-label">
                                        Additional Note <span class="text-muted">(Optional)</span>
                                    </label>
                                    <textarea class="form-control" id="additional_note" name="additional_note"
                                        rows="2"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mb-3">
                        <div class="card-header">
                            <h4 class="card-title mb-0">
                                <i class="ri-video-line me-1"></i> Video Lecture Selection
                            </h4>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="video_lecture_id" class="form-label">
                                    Select Video Lecture <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="video_lecture_id" name="video_lecture_id" required>
                                    <option value="">Select a Video Lecture</option>
                                    @foreach($videoLectures as $lecture)
                                        <option value="{{ $lecture->id }}">{{ $lecture->title }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div id="lectureLoading" class="text-center py-3" style="display: none;">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mb-3" id="subjectSelectionCard" style="display: none;">
                        <div class="card-header">
                            <h4 class="card-title mb-0">
                                <i class="ri-file-list-line me-1"></i> Subject &amp; Version Selection
                            </h4>
                        </div>
                        <div class="card-body">
                            <div id="subjectsContainer">
                                <!-- Subjects will be loaded here -->
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card sticky-top" style="top: 20px;">
                        <div class="card-header">
                            <h4 class="card-title mb-0">
                                <i class="ri-price-tag-3-line me-1"></i> Price Summary
                            </h4>
                        </div>
                        <div class="card-body">
                            <div id="priceSummary">
                                <div class="text-center text-muted py-4">
                                    <i class="ri-shopping-cart-line fs-24 d-block mb-2"></i>
                                    <p class="mb-0">Select lecture and versions to see pricing</p>
                                </div>
                            </div>
                            <div class="mt-3 pt-3 border-top">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="fw-semibold">Subtotal:</span>
                                    <span class="fw-semibold" id="subtotalDisplay">৳0.00</span>
                                </div>
                                <input type="hidden" id="courier_charge" name="courier_charge" value="0">
                                <div class="mb-2">
                                    <label for="discount_amount" class="form-label small fw-semibold">
                                        Discount
                                    </label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text">৳</span>
                                        <input type="number" class="form-control" id="discount_amount"
                                            name="discount_amount" step="0.01" min="0" value="0.00">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="payment_amount" class="form-label small fw-semibold">
                                        Payment Amount <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">৳</span>
                                        <input type="number" class="form-control" id="payment_amount" name="payment_amount"
                                            step="0.01" min="0" required placeholder="0.00">
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                    <span class="fs-16 fw-bold">Total:</span>
                                    <span class="fs-18 fw-bold text-primary" id="totalDisplay">৳0.00</span>
                                </div>
                            </div>
                            <button type="button" class="btn btn-primary w-100 mt-3" id="orderButton" disabled>
                                <i class="ri-check-line me-1"></i> Place Order
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="confirmationModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmationModalLabel">
                        <i class="ri-checkbox-circle-line me-1 text-success"></i> Confirm Order
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="fw-semibold mb-3">Customer Details</h6>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td class="text-muted" style="width: 40%;">Name:</td>
                                    <td class="fw-semibold" id="confirmName"></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Phone:</td>
                                    <td class="fw-semibold" id="confirmPhone"></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Email:</td>
                                    <td id="confirmEmail">-</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Address:</td>
                                    <td id="confirmAddress"></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-semibold mb-3">Order Details</h6>
                            <table class="table table-sm table-borderless" id="confirmOrderTable">
                                <tr>
                                    <td class="text-muted" style="width: 40%;">Lecture:</td>
                                    <td class="fw-semibold" id="confirmLecture"></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Subtotal:</td>
                                    <td id="confirmSubtotal"></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Discount:</td>
                                    <td id="confirmDiscount"></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Total:</td>
                                    <td class="fw-bold text-primary" id="confirmTotal"></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="mt-3">
                        <h6 class="fw-semibold mb-2">Selected Versions</h6>
                        <div id="confirmItemsList" class="border rounded p-3" style="max-height: 300px; overflow-y: auto;">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="ri-close-line me-1"></i> Cancel
                    </button>
                    <button type="button" class="btn btn-primary" id="confirmOrderButton">
                        <i class="ri-check-line me-1"></i> Confirm &amp; Place Order
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .subject-item {
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            transition: all 0.3s ease;
        }

        .subject-item:hover {
            border-color: #3bc0c3;
            box-shadow: 0 2px 8px rgba(59, 192, 195, 0.1);
        }

        .version-row {
            border: 1px solid #dee2e6;
            border-radius: 6px;
            padding: 10px 15px;
            margin-bottom: 10px;
            transition: all 0.2s ease;
            background-color: #fff;
        }

        .version-row:hover {
            border-color: #3bc0c3;
            background-color: #f8fcfc;
        }

        .version-row.selected {
            border-color: #3bc0c3;
            background-color: #effbfb;
        }

        .price-summary-item {
            padding: 8px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .price-summary-item:last-child {
            border-bottom: none;
        }

        .sticky-top {
            z-index: 1020;
        }
    </style>
@endpush

@push('scripts')
    <script>
        $(document).ready(function () {
            let selectedVersions = [];
            let lectureData = null;
            let subtotal = 0;
            let discountAmount = 0;
            let paymentAmount = 0;

            $('#billing_division_id').on('change', function () {
                const divisionId = $(this).val();
                $('#billing_district_id').prop('disabled', !divisionId).html('<option value="">Select District</option>');
                $('#billing_thana_id').prop('disabled', true).html('<option value="">Select Thana</option>');

                if (divisionId) {
                    $.get(`/api/divisions/${divisionId}/districts`)
                        .done(function (data) {
                            let options = '<option value="">Select District</option>';
                            data.forEach(function (district) {
                                options += `<option value="${district.id}">${district.name}</option>`;
                            });
                            $('#billing_district_id').html(options).prop('disabled', false);
                        });
                }
            });

            $('#billing_district_id').on('change', function () {
                const districtId = $(this).val();
                $('#billing_thana_id').prop('disabled', !districtId).html('<option value="">Select Thana</option>');

                if (districtId) {
                    $.get(`/api/districts/${districtId}/thanas`)
                        .done(function (data) {
                            let options = '<option value="">Select Thana</option>';
                            data.forEach(function (thana) {
                                options += `<option value="${thana.id}">${thana.name}</option>`;
                            });
                            $('#billing_thana_id').html(options).prop('disabled', false);
                        });
                }
            });

            $('#video_lecture_id').on('change', function () {
                const lectureId = $(this).val();
                selectedVersions = [];
                lectureData = null;
                $('#subjectSelectionCard').hide();
                $('#subjectsContainer').html('');
                updatePriceSummary();

                if (lectureId) {
                    $('#lectureLoading').show();
                    $.get('{{ route("admin.custom-video-lecture-order.lecture-details") }}', { video_lecture_id: lectureId })
                        .done(function (response) {
                            lectureData = response;
                            renderSubjects(response.subjects);
                            $('#subjectSelectionCard').show();
                        })
                        .always(function () {
                            $('#lectureLoading').hide();
                        });
                }
            });

            function renderSubjects(subjects) {
                let html = '';
                subjects.forEach(function (subject) {
                    html += `
                        <div class="subject-item" data-lecture-subject-id="${subject.id}">
                            <h6 class="mb-3 border-bottom pb-2">${subject.name}</h6>
                            ${renderVersions(subject)}
                        </div>
                    `;
                });
                if (!html) {
                    html = '<p class="text-muted mb-0">No active subject versions available for this lecture.</p>';
                }
                $('#subjectsContainer').html(html);
            }

            function renderVersions(subject) {
                let html = '<div class="row">';
                subject.versions.forEach(function (version) {
                    const displayName = `${subject.name} (${version.version_label})`;
                    html += `
                        <div class="col-md-6">
                            <div class="version-row" data-version-id="${version.id}" data-price="${version.price}">
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                    <div class="form-check mb-0">
                                        <input class="form-check-input version-checkbox" type="checkbox"
                                            id="version-${version.id}"
                                            data-version-id="${version.id}"
                                            data-price="${version.price}"
                                            data-name="${displayName}">
                                        <label class="form-check-label fw-semibold cursor-pointer" for="version-${version.id}">
                                            ${version.version_label}
                                            <span class="badge bg-light text-dark border ms-2">৳${formatPrice(version.price)}</span>
                                        </label>
                                    </div>
                                    <div class="price-control" style="display:none; width: 140px;">
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text">৳</span>
                                            <input type="number" class="form-control price-input"
                                                min="0" step="0.01" value="${version.price}"
                                                data-version-id="${version.id}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                });
                html += '</div>';
                return html;
            }

            $(document).on('change', '.version-checkbox', function () {
                const versionId = $(this).data('version-id');
                const $container = $(this).closest('.version-row');
                const isChecked = $(this).is(':checked');

                if (isChecked) {
                    $container.addClass('selected');
                    $container.find('.price-control').fadeIn(200);

                    const price = parseFloat($container.find('.price-input').val()) || parseFloat($(this).data('price')) || 0;
                    const name = $(this).data('name');

                    selectedVersions.push({
                        version_id: versionId,
                        price: price,
                        name: name,
                        total: price
                    });
                } else {
                    $container.removeClass('selected');
                    $container.find('.price-control').fadeOut(200);
                    $container.find('.price-input').val($(this).data('price'));
                    selectedVersions = selectedVersions.filter(item => item.version_id !== versionId);
                }

                updatePriceSummary();
                checkFormValidity();
            });

            $(document).on('input change', '.price-input', function () {
                const versionId = $(this).data('version-id');
                const price = parseFloat($(this).val()) || 0;
                const item = selectedVersions.find(i => i.version_id === versionId);
                if (item) {
                    item.price = price;
                    item.total = price;
                    updatePriceSummary();
                    checkFormValidity();
                }
            });

            function updatePriceSummary() {
                subtotal = 0;
                let itemsHtml = '';

                selectedVersions.forEach(function (item) {
                    subtotal += item.total;
                    itemsHtml += `
                        <div class="price-summary-item">
                            <div class="d-flex justify-content-between">
                                <span class="small">${item.name}</span>
                                <span class="small">৳${formatPrice(item.total)}</span>
                            </div>
                        </div>
                    `;
                });

                $('#priceSummary').html(itemsHtml || `
                    <div class="text-center text-muted py-4">
                        <i class="ri-shopping-cart-line fs-24 d-block mb-2"></i>
                        <p class="mb-0">Select lecture and versions to see pricing</p>
                    </div>
                `);

                $('#subtotalDisplay').text('৳' + formatPrice(subtotal));
                calculateTotal();
            }

            function calculateTotal() {
                discountAmount = parseFloat($('#discount_amount').val()) || 0;
                const total = Math.max(0, subtotal - discountAmount);
                paymentAmount = total;

                $('#payment_amount').val(paymentAmount.toFixed(2));
                $('#totalDisplay').text('৳' + formatPrice(paymentAmount));
            }

            $('#discount_amount').on('input change', function () {
                calculateTotal();
                checkFormValidity();
            });

            $('#payment_amount').on('input change', function () {
                paymentAmount = parseFloat($(this).val()) || 0;
                $('#totalDisplay').text('৳' + formatPrice(paymentAmount));
                checkFormValidity();
            });

            function formatPrice(price) {
                return parseFloat(price).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            }

            function checkFormValidity() {
                const isValid = $('#billing_name').val() &&
                    $('#billing_phone').val() &&
                    $('#billing_street').val() &&
                    $('#billing_division_id').val() &&
                    $('#billing_district_id').val() &&
                    $('#billing_thana_id').val() &&
                    $('#video_lecture_id').val() &&
                    selectedVersions.length > 0;
                $('#orderButton').prop('disabled', !isValid);
            }

            $('#billing_name, #billing_phone, #billing_street, #billing_division_id, #billing_district_id, #billing_thana_id').on('input change', checkFormValidity);

            $('#billing_phone').on('input', function () {
                const phone = $(this).val();
                if (phone.length === 11) {
                    $.get('{{ route("admin.custom-video-lecture-order.check-phone") }}', { phone: phone })
                        .done(function (response) {
                            if (response.found && response.data) {
                                const data = response.data;
                                $('#billing_name').val(data.billing_name);
                                $('#billing_email').val(data.billing_email);
                                $('#billing_street').val(data.billing_street);
                                $('#billing_post').val(data.billing_post);

                                if (data.billing_division_id) {
                                    $('#billing_division_id').val(data.billing_division_id);

                                    $.get(`/api/divisions/${data.billing_division_id}/districts`)
                                        .done(function (districts) {
                                            let options = '<option value="">Select District</option>';
                                            districts.forEach(function (district) {
                                                options += `<option value="${district.id}">${district.name}</option>`;
                                            });
                                            $('#billing_district_id').html(options).prop('disabled', false);

                                            if (data.billing_district_id) {
                                                $('#billing_district_id').val(data.billing_district_id);

                                                $.get(`/api/districts/${data.billing_district_id}/thanas`)
                                                    .done(function (thanas) {
                                                        let options = '<option value="">Select Thana</option>';
                                                        thanas.forEach(function (thana) {
                                                            options += `<option value="${thana.id}">${thana.name}</option>`;
                                                        });
                                                        $('#billing_thana_id').html(options).prop('disabled', false);

                                                        if (data.billing_thana_id) {
                                                            $('#billing_thana_id').val(data.billing_thana_id);
                                                        }
                                                        checkFormValidity();
                                                    });
                                            } else {
                                                checkFormValidity();
                                            }
                                        });
                                } else {
                                    checkFormValidity();
                                }
                            }
                        });
                }
            });

            $('#orderButton').click(function () {
                $('#confirmName').text($('#billing_name').val());
                $('#confirmPhone').text($('#billing_phone').val());
                $('#confirmEmail').text($('#billing_email').val() || '-');
                $('#confirmAddress').text($('#billing_street').val());

                $('#confirmLecture').text($("#video_lecture_id option:selected").text());
                $('#confirmSubtotal').text('৳' + formatPrice(subtotal));
                $('#confirmDiscount').text('৳' + formatPrice(discountAmount));
                $('#confirmTotal').text('৳' + formatPrice(paymentAmount));

                let itemsHtml = '';
                selectedVersions.forEach(item => {
                    itemsHtml += `<div class="d-flex justify-content-between mb-1">
                                    <span>${item.name}</span>
                                    <span>৳${formatPrice(item.total)}</span>
                                </div>`;
                });
                $('#confirmItemsList').html(itemsHtml);

                $('#confirmationModal').modal('show');
            });

            $('#confirmOrderButton').click(function () {
                const btn = $(this);
                btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Processing...');

                const formData = {
                    _token: '{{ csrf_token() }}',
                    billing_name: $('#billing_name').val(),
                    billing_phone: $('#billing_phone').val(),
                    billing_email: $('#billing_email').val(),
                    billing_street: $('#billing_street').val(),
                    billing_division_id: $('#billing_division_id').val(),
                    billing_district_id: $('#billing_district_id').val(),
                    billing_thana_id: $('#billing_thana_id').val(),
                    billing_post: $('#billing_post').val(),
                    additional_note: $('#additional_note').val(),
                    video_lecture_id: $('#video_lecture_id').val(),
                    selected_versions: selectedVersions.map(item => ({
                        version_id: item.version_id,
                        price: item.price
                    })),
                    discount_amount: $('#discount_amount').val() || 0,
                    payment_amount: $('#payment_amount').val() || 0
                };

                $.post('{{ route("admin.custom-video-lecture-order.store") }}', formData)
                    .done(function () {
                        $('#confirmationModal').modal('hide');
                        alert('Order created successfully!');
                        window.location.reload();
                    })
                    .fail(function (xhr) {
                        btn.prop('disabled', false).html('<i class="ri-check-line me-1"></i> Confirm & Place Order');
                        let msg = 'Failed to create order.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            msg = xhr.responseJSON.message;
                        }
                        alert(msg);
                    });
            });
        });
    </script>
@endpush
