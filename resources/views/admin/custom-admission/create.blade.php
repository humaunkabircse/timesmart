@extends('layouts.admin')

@section('title', 'Custom Admission')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Custom Admission</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                            <li class="breadcrumb-item active">Custom Admission</li>
                        </ol>
                    </div>
                </div>
                <p class="text-muted">Create custom admission for students with manual payment method.</p>
            </div>
        </div>

        <form id="customAdmissionForm">
            @csrf
            <div class="row">
                <!-- Left Column: User Information & Course Selection -->
                <div class="col-lg-8">
                    <!-- User Information Card -->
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

                    <!-- Course Selection Card -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h4 class="card-title mb-0">
                                <i class="ri-book-open-line me-1"></i> Course Selection
                            </h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="course_id" class="form-label">
                                        Select Course <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select" id="course_id" name="course_id" required>
                                        <option value="">Select a Course</option>
                                        @foreach($courses as $course)
                                            <option value="{{ $course->id }}">{{ $course->title }}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-md-6 mb-3" id="batchSelectionWrapper" style="display: none;">
                                    <label for="batch_id" class="form-label">
                                        Select Batch <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select" id="batch_id" name="batch_id" required>
                                        <option value="">Select a Batch</option>
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            <div id="courseLoading" class="text-center py-3" style="display: none;">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Subject Selection Card -->
                    <div class="card mb-3" id="subjectSelectionCard" style="display: none;">
                        <div class="card-header">
                            <h4 class="card-title mb-0">
                                <i class="ri-file-list-line me-1"></i> Subject & Book Selection
                            </h4>
                        </div>
                        <div class="card-body">
                            <div id="subjectsContainer">
                                <!-- Subjects will be loaded here -->
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Price Summary (Floating) -->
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
                                    <p class="mb-0">Select course and subjects to see pricing</p>
                                </div>
                            </div>
                            <div class="mt-3 pt-3 border-top">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="fw-semibold">Subtotal:</span>
                                    <span class="fw-semibold" id="subtotalDisplay">৳0.00</span>
                                </div>
                                <div class="mb-3">
                                    <label for="discount_amount" class="form-label small fw-semibold">
                                        Discount Amount
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">৳</span>
                                        <input type="number" class="form-control" id="discount_amount"
                                            name="discount_amount" step="0.01" min="0" value="0" placeholder="0.00">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="courier_charge" class="form-label small fw-semibold">
                                        Courier Charge
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">৳</span>
                                        <input type="number" class="form-control" id="courier_charge" name="courier_charge"
                                            step="0.01" min="0" value="0" placeholder="0.00">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="is_cod" name="is_cod">
                                        <label class="form-check-label fw-semibold small" for="is_cod">
                                            Cash on Delivery for Books
                                        </label>
                                    </div>
                                    <small class="text-muted d-block mt-1" id="codNote" style="display: none;">
                                        Books price and courier charge will be paid on delivery.
                                    </small>
                                </div>
                                <div class="mb-3" id="codWrapper" style="display: none;">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="small fw-semibold text-danger">COD Amount:</span>
                                        <span class="small fw-semibold text-danger" id="codDisplay">৳0.00</span>
                                    </div>
                                    <input type="hidden" name="cod_amount" id="cod_amount" value="0">
                                </div>
                                <div class="mb-3">
                                    <label for="payment_amount" class="form-label small fw-semibold">
                                        Paid Amount (Admission Fee) <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">৳</span>
                                        <input type="number" class="form-control" id="payment_amount" name="payment_amount"
                                            step="0.01" min="0" required placeholder="0.00">
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                    <span class="fs-16 fw-bold">Total Payable:</span>
                                    <span class="fs-18 fw-bold text-primary" id="totalDisplay">৳0.00</span>
                                </div>
                            </div>
                            <button type="button" class="btn btn-primary w-100 mt-3" id="admitButton" disabled>
                                <i class="ri-check-line me-1"></i> Admit Student
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Confirmation Modal -->
    <div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="confirmationModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmationModalLabel">
                        <i class="ri-checkbox-circle-line me-1 text-success"></i> Confirm Admission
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
                            <h6 class="fw-semibold mb-3">Course & Selection</h6>
                            <table class="table table-sm table-borderless" id="confirmCourseTable">
                                <tr>
                                    <td class="text-muted" style="width: 40%;">Course:</td>
                                    <td class="fw-semibold" id="confirmCourse"></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Subjects:</td>
                                    <td id="confirmSubjects"></td>
                                </tr>
                                <tbody id="confirmPricingDetails">
                                    <!-- Pricing details will be inserted here -->
                                </tbody>
                                <tr id="confirmCodRow" style="display: none;">
                                    <td class="text-muted">COD Amount:</td>
                                    <td class="fw-bold text-danger" id="confirmCod"></td>
                                </tr>
                                <tr>
                                    <td class="text-muted" id="confirmTotalLabel">Total:</td>
                                    <td class="fw-bold text-primary" id="confirmTotal"></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="mt-3">
                        <h6 class="fw-semibold mb-2">Selected Items</h6>
                        <div id="confirmItemsList" class="border rounded p-3" style="max-height: 300px; overflow-y: auto;">
                            <!-- Items will be listed here -->
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="ri-close-line me-1"></i> Cancel
                    </button>
                    <button type="button" class="btn btn-primary" id="confirmAdmitButton">
                        <i class="ri-check-line me-1"></i> Confirm & Admit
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

        .subject-item.selected {
            border-color: #3bc0c3;
            background-color: #f0fdfd;
        }

        .book-option {
            border: 1px solid #dee2e6;
            border-radius: 6px;
            padding: 10px;
            margin: 5px;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-block;
            min-width: 120px;
            text-align: center;
        }

        .book-option:hover {
            border-color: #3bc0c3;
            background-color: #f0fdfd;
        }

        .book-option.selected {
            border-color: #3bc0c3;
            background-color: #3bc0c3;
            color: white;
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
            let selectedSubjects = [];
            let courseData = null;
            let districts = [];
            let thanas = [];
            let subtotal = 0;
            let discountAmount = 0;
            let paymentAmount = 0;
            let courierCharge = 0;
            let codAmount = 0;
            let subjectsSubtotal = 0;
            let booksSubtotal = 0;
            let isUpdatingDiscount = false;
            let isUpdatingPayment = false;
            let isFetchingCourier = false;

            // Function to fetch courier charge from backend
            function fetchCourierCharge() {
                const thanaId = $('#billing_thana_id').val();
                if (!thanaId) {
                    $('#courier_charge').val(0);
                    updatePaymentFields();
                    return;
                }

                // Prepare selected subjects data for the backend
                const subjectsData = selectedSubjects.map(s => ({
                    book_version: s.book_version
                }));

                if (subjectsData.length === 0) {
                    $('#courier_charge').val(0);
                    updatePaymentFields();
                    return;
                }

                isFetchingCourier = true;
                $.ajax({
                    url: '{{ route("admin.custom-admission.calculate-courier-charge") }}',
                    method: 'POST',
                    data: {
                        billing_thana_id: thanaId,
                        selected_subjects: subjectsData
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        const charge = parseFloat(response.courier_charge) || 0;
                        $('#courier_charge').val(charge.toFixed(2));
                        updatePaymentFields();
                    },
                    error: function () {
                        console.error('Failed to fetch courier charge');
                    },
                    complete: function () {
                        isFetchingCourier = false;
                    }
                });
            }

            // Load districts when division changes
            $('#billing_division_id').on('change', function () {
                const divisionId = $(this).val();
                $('#billing_district_id').prop('disabled', !divisionId).html('<option value="">Select District</option>');
                $('#billing_thana_id').prop('disabled', true).html('<option value="">Select Thana</option>');
                thanas = [];

                if (divisionId) {
                    $.get(`/api/divisions/${divisionId}/districts`)
                        .done(function (data) {
                            districts = data;
                            let options = '<option value="">Select District</option>';
                            data.forEach(function (district) {
                                options += `<option value="${district.id}">${district.name}</option>`;
                            });
                            $('#billing_district_id').html(options).prop('disabled', false);
                        })
                        .fail(function () {
                            alert('Failed to load districts');
                        });
                }
            });

            // Load thanas when district changes
            $('#billing_district_id').on('change', function () {
                const districtId = $(this).val();
                $('#billing_thana_id').prop('disabled', !districtId).html('<option value="">Select Thana</option>');

                if (districtId) {
                    $.get(`/api/districts/${districtId}/thanas`)
                        .done(function (data) {
                            thanas = data;
                            let options = '<option value="">Select Thana</option>';
                            data.forEach(function (thana) {
                                options += `<option value="${thana.id}">${thana.name}</option>`;
                            });
                            $('#billing_thana_id').html(options).prop('disabled', false);
                            fetchCourierCharge();
                        })
                        .fail(function () {
                            alert('Failed to load thanas');
                        });
                }
            });

            // Fetch courier charge when thana selection manually changes
            $('#billing_thana_id').on('change', function () {
                fetchCourierCharge();
            });

            // Load course details when course is selected
            $('#course_id').on('change', function () {
                const courseId = $(this).val();
                selectedSubjects = [];
                courseData = null;
                $('#subjectSelectionCard').hide();
                $('#batchSelectionWrapper').hide();
                $('#subjectsContainer').html('');
                $('#batch_id').html('<option value="">Select a Batch</option>');
                updatePriceSummary();

                if (courseId) {
                    $('#courseLoading').show();
                    $.get('{{ route("admin.custom-admission.course-details") }}', { course_id: courseId })
                        .done(function (response) {
                            courseData = response;

                            // Populate batches
                            let batchOptions = '<option value="">Select a Batch</option>';
                            if (response.batches && response.batches.length > 0) {
                                response.batches.forEach(function (batch) {
                                    batchOptions += `<option value="${batch.id}" ${batch.id == response.batch.id ? 'selected' : ''}>${batch.name}</option>`;
                                });
                                $('#batch_id').html(batchOptions);
                                $('#batchSelectionWrapper').show();
                            }

                            renderSubjects(response.subjects);
                            $('#subjectSelectionCard').show();
                        })
                        .fail(function () {
                            alert('Failed to load course details');
                        })
                        .always(function () {
                            $('#courseLoading').hide();
                        });
                }
            });

            // Load batch subjects when batch is selected
            $('#batch_id').on('change', function () {
                const courseId = $('#course_id').val();
                const batchId = $(this).val();
                selectedSubjects = [];
                $('#subjectsContainer').html('');
                updatePriceSummary();

                if (courseId && batchId) {
                    $('#courseLoading').show();
                    $.get('{{ route("admin.custom-admission.course-details") }}', {
                        course_id: courseId,
                        batch_id: batchId
                    })
                        .done(function (response) {
                            courseData = response;
                            renderSubjects(response.subjects);
                        })
                        .fail(function () {
                            alert('Failed to load batch subjects');
                        })
                        .always(function () {
                            $('#courseLoading').hide();
                        });
                }
            });

            // Render subjects
            function renderSubjects(subjects) {
                let html = '';
                subjects.forEach(function (subject, index) {
                    const isSubjectSelected = selectedSubjects.some(s => s.subject_id === subject.id);
                    html += `
                                                            <div class="subject-item" data-subject-id="${subject.id}">
                                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                                    <div class="flex-grow-1">
                                                                        <div class="form-check">
                                                                            <input class="form-check-input subject-checkbox" 
                                                                                   type="checkbox" 
                                                                                   id="subject-checkbox-${subject.id}" 
                                                                                   data-subject-id="${subject.id}"
                                                                                   data-subject-index="${index}"
                                                                                   ${isSubjectSelected ? 'checked' : ''}>
                                                                            <label class="form-check-label" for="subject-checkbox-${subject.id}">
                                                                                <h6 class="mb-1 d-inline">${subject.name}</h6>
                                                                            </label>
                                                                        </div>
                                                                        ${subject.description ? `<p class="text-muted small mb-0 ms-4">${subject.description}</p>` : ''}
                                                                    </div>
                                                                    <div class="text-end">
                                                                        <span class="badge bg-primary">৳${formatPrice(subject.price)}</span>
                                                                    </div>
                                                                </div>
                                                                <div class="mt-3 subject-books-container" id="books-${subject.id}" style="display: ${isSubjectSelected ? 'block' : 'none'};">
                                                                    <label class="form-label small fw-semibold">Select Book:</label>
                                                                    <div class="book-options">
                                                                        ${renderBookOptions(subject, index)}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        `;
                });
                $('#subjectsContainer').html(html);
            }

            // Render book options
            function renderBookOptions(subject, subjectIndex) {
                let html = '';
                subject.books.forEach(function (book, bookIndex) {
                    const isSelected = selectedSubjects.some(s =>
                        s.subject_id === subject.id && s.book_version === book.book_version
                    );
                    html += `
                                                            <div class="book-option ${isSelected ? 'selected' : ''}" 
                                                                 data-subject-id="${subject.id}"
                                                                 data-subject-index="${subjectIndex}"
                                                                 data-book-index="${bookIndex}"
                                                                 data-book-material-id="${book.id || ''}"
                                                                 data-book-version="${book.book_version}"
                                                                 data-book-price="${book.price}">
                                                                <div class="fw-semibold">${book.version}</div>
                                                                <div class="small">৳${formatPrice(book.price)}</div>
                                                            </div>
                                                        `;
                });
                return html;
            }

            // Handle subject checkbox change
            $(document).on('change', '.subject-checkbox', function () {
                const subjectId = parseInt($(this).data('subject-id'));
                const subjectIndex = $(this).data('subject-index');
                const isChecked = $(this).is(':checked');
                const $booksContainer = $(`#books-${subjectId}`);

                if (isChecked) {
                    // Show books container
                    $booksContainer.slideDown();

                    // Check if subject is already in selectedSubjects
                    const existingSelection = selectedSubjects.find(s => s.subject_id === subjectId);

                    if (!existingSelection) {
                        // Find subject data
                        const subject = courseData.subjects[subjectIndex];
                        const subjectPrice = parseFloat(subject.price);

                        // Automatically select "No Book" option
                        const noBookOption = subject.books.find(book => book.book_version === 'no_book');

                        if (noBookOption) {
                            // Add subject with "No Book" selected
                            selectedSubjects.push({
                                subject_id: subjectId,
                                subject_name: subject.name,
                                subject_price: subjectPrice,
                                book_material_id: noBookOption ? (noBookOption.id || null) : null,
                                book_version: 'no_book',
                                book_price: 0,
                                total_price: subjectPrice
                            });

                            // Mark "No Book" option as selected
                            $(`.book-option[data-subject-id="${subjectId}"][data-book-version="no_book"]`).addClass('selected');
                        } else {
                            // If "No Book" option doesn't exist, just add subject without book
                            selectedSubjects.push({
                                subject_id: subjectId,
                                subject_name: subject.name,
                                subject_price: subjectPrice,
                                book_material_id: null,
                                book_version: 'no_book',
                                book_price: 0,
                                total_price: subjectPrice
                            });
                        }

                        // Update UI
                        updatePriceSummary();
                        fetchCourierCharge(); // Recalculate courier charge
                        checkFormValidity();
                    }
                } else {
                    // Hide books container and remove subject from selection
                    $booksContainer.slideUp();

                    // Remove subject from selectedSubjects
                    selectedSubjects = selectedSubjects.filter(s => s.subject_id !== subjectId);

                    // Clear all book selections for this subject
                    $(`.book-option[data-subject-id="${subjectId}"]`).removeClass('selected');

                    // Update UI
                    updateBookSelectionUI();
                    updatePriceSummary();
                    fetchCourierCharge(); // Recalculate courier charge
                    checkFormValidity();
                }
            });

            // Handle book selection
            $(document).on('click', '.book-option', function () {
                const subjectId = parseInt($(this).data('subject-id'));
                const bookMaterialId = $(this).data('book-material-id') || null;
                const bookVersion = $(this).data('book-version');
                const bookPrice = parseFloat($(this).data('book-price'));
                const subjectIndex = $(this).data('subject-index');

                // Ensure subject checkbox is checked
                const $subjectCheckbox = $(`#subject-checkbox-${subjectId}`);
                if (!$subjectCheckbox.is(':checked')) {
                    $subjectCheckbox.prop('checked', true);
                    $(`#books-${subjectId}`).slideDown();
                }

                // Find subject data
                const subject = courseData.subjects[subjectIndex];
                const subjectPrice = parseFloat(subject.price);

                // Check if this exact selection already exists (toggle off)
                const existingIndex = selectedSubjects.findIndex(s =>
                    s.subject_id === subjectId && s.book_version === bookVersion
                );

                if (existingIndex > -1) {
                    // If already selected, remove it (toggle off)
                    selectedSubjects.splice(existingIndex, 1);
                } else {
                    // Remove existing selection for this subject (only one book per subject)
                    selectedSubjects = selectedSubjects.filter(s => s.subject_id !== subjectId);

                    // Add new selection
                    selectedSubjects.push({
                        subject_id: subjectId,
                        subject_name: subject.name,
                        subject_price: subjectPrice,
                        book_material_id: bookMaterialId,
                        book_version: bookVersion,
                        book_price: bookPrice,
                        total_price: subjectPrice + bookPrice
                    });
                }

                // Update UI
                updateBookSelectionUI();
                updatePriceSummary();
                fetchCourierCharge(); // Recalculate courier charge
                checkFormValidity();
            });

            // Update book selection UI
            function updateBookSelectionUI() {
                $('.book-option').removeClass('selected');
                selectedSubjects.forEach(function (selection) {
                    $(`.book-option[data-subject-id="${selection.subject_id}"][data-book-version="${selection.book_version}"]`)
                        .addClass('selected');
                });
            }

            // Update price summary
            function updatePriceSummary() {
                if (selectedSubjects.length === 0) {
                    $('#priceSummary').html(`
                                                            <div class="text-center text-muted py-4">
                                                                <i class="ri-shopping-cart-line fs-24 d-block mb-2"></i>
                                                                <p class="mb-0">Select course and subjects to see pricing</p>
                                                            </div>
                                                        `);
                    $('#subtotalDisplay').text('৳0.00');
                    $('#totalDisplay').text('৳0.00');
                    subtotal = 0;
                    updatePaymentFields();
                    return;
                }

                subtotal = 0;
                subjectsSubtotal = 0;
                booksSubtotal = 0;
                let itemsHtml = '';

                selectedSubjects.forEach(function (selection) {
                    subtotal += selection.total_price;
                    subjectsSubtotal += selection.subject_price;
                    booksSubtotal += selection.book_price;

                    const bookLabel = selection.book_version === 'no_book' ? 'No Book' :
                        selection.book_version.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase());
                    itemsHtml += `
                                                            <div class="price-summary-item">
                                                                <div class="d-flex justify-content-between">
                                                                    <span class="small">${selection.subject_name}</span>
                                                                    <span class="small">৳${formatPrice(selection.subject_price)}</span>
                                                                </div>
                                                                ${selection.book_price > 0 ? `
                                                                    <div class="d-flex justify-content-between text-muted">
                                                                        <span class="small ms-3">${bookLabel}</span>
                                                                        <span class="small">৳${formatPrice(selection.book_price)}</span>
                                                                    </div>
                                                                ` : ''}
                                                            </div>
                                                        `;
                });

                $('#priceSummary').html(itemsHtml);
                $('#subtotalDisplay').text('৳' + formatPrice(subtotal));
                updatePaymentFields();
            }

            // Update payment fields based on subtotal, courier, COD, and discount/payment
            function updatePaymentFields() {
                const isCod = $('#is_cod').is(':checked');
                courierCharge = parseFloat($('#courier_charge').val()) || 0;

                if (isCod) {
                    $('#codNote, #codWrapper').show();
                    codAmount = booksSubtotal + courierCharge;
                    $('#codDisplay').text('৳' + formatPrice(codAmount));
                    $('#cod_amount').val(codAmount.toFixed(2));
                } else {
                    $('#codNote, #codWrapper').hide();
                    codAmount = 0;
                    $('#cod_amount').val(0);
                }

                // If not currently updating, sync the fields
                if (!isUpdatingDiscount && !isUpdatingPayment) {
                    if (isCod) {
                        // Payment = Subjects Subtotal - Discount
                        paymentAmount = Math.max(0, subjectsSubtotal - discountAmount);
                    } else {
                        // Payment = Subtotal + Courier - Discount
                        paymentAmount = Math.max(0, subtotal + courierCharge - discountAmount);
                    }
                    $('#payment_amount').val(paymentAmount.toFixed(2));
                }

                // Update total display (shows current payable/paid amount)
                $('#totalDisplay').text('৳' + formatPrice(paymentAmount));
            }

            // Handle Courier Charge change
            $('#courier_charge').on('input change', function () {
                updatePaymentFields();
            });

            // Handle COD checkbox change
            $('#is_cod').on('change', function () {
                updatePaymentFields();
                checkFormValidity();
            });

            // Format price
            function formatPrice(price) {
                return parseFloat(price).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            }

            // Check form validity
            function checkFormValidity() {
                const hasName = $('#billing_name').val().trim();
                const hasPhone = $('#billing_phone').val().trim();
                const hasStreet = $('#billing_street').val().trim();
                const hasDivision = $('#billing_division_id').val();
                const hasDistrict = $('#billing_district_id').val();
                const hasThana = $('#billing_thana_id').val();
                const hasCourse = $('#course_id').val();
                const hasBatch = $('#batch_id').val();
                const hasSubjects = selectedSubjects.length > 0;
                const hasPayment = parseFloat($('#payment_amount').val()) > 0;

                const isValid = hasName && hasPhone && hasStreet && hasDivision &&
                    hasDistrict && hasThana && hasCourse && hasBatch && hasSubjects && hasPayment;

                $('#admitButton').prop('disabled', !isValid);
            }

            // Validate phone number and auto-fill
            $('#billing_phone').on('input', function () {
                const phone = $(this).val().replace(/\D/g, '');
                if (phone.length > 11) {
                    $(this).val(phone.substring(0, 11));
                } else {
                    $(this).val(phone);
                }

                // Auto-fill if phone number is valid
                if (phone.length === 11 && (phone.startsWith('01') || phone.startsWith('8801'))) {
                    $.get('{{ route("admin.custom-admission.check-phone") }}', { phone: phone })
                        .done(function (response) {
                            if (response.found && response.data) {
                                const data = response.data;

                                // Populate basic fields
                                if (data.billing_name) $('#billing_name').val(data.billing_name);
                                if (data.billing_email) $('#billing_email').val(data.billing_email);
                                if (data.billing_street) $('#billing_street').val(data.billing_street);
                                if (data.billing_post) $('#billing_post').val(data.billing_post);

                                // Handle Division -> District -> Thana chain
                                if (data.billing_division_id) {
                                    $('#billing_division_id').val(data.billing_division_id);

                                    // Load Districts
                                    $.get(`/api/divisions/${data.billing_division_id}/districts`)
                                        .done(function (districts) {
                                            let districtOptions = '<option value="">Select District</option>';
                                            districts.forEach(function (district) {
                                                districtOptions += `<option value="${district.id}">${district.name}</option>`;
                                            });
                                            $('#billing_district_id').html(districtOptions).prop('disabled', false);

                                            // Select District
                                            if (data.billing_district_id) {
                                                $('#billing_district_id').val(data.billing_district_id);

                                                // Load Thanas
                                                $.get(`/api/districts/${data.billing_district_id}/thanas`)
                                                    .done(function (thanas) {
                                                        let thanaOptions = '<option value="">Select Thana</option>';
                                                        thanas.forEach(function (thana) {
                                                            thanaOptions += `<option value="${thana.id}">${thana.name}</option>`;
                                                        });
                                                        $('#billing_thana_id').html(thanaOptions).prop('disabled', false);

                                                        // Select Thana
                                                        if (data.billing_thana_id) {
                                                            $('#billing_thana_id').val(data.billing_thana_id);
                                                            fetchCourierCharge();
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

                checkFormValidity();
            });

            // Watch form fields
            $('#billing_name, #billing_street, #billing_division_id, #billing_district_id, #billing_thana_id, #course_id, #batch_id')
                .on('change input', checkFormValidity);

            // Watch discount amount input
            $('#discount_amount').on('input change', function () {
                if (isUpdatingPayment) return;

                isUpdatingDiscount = true;
                const isCod = $('#is_cod').is(':checked');
                const discount = parseFloat($(this).val()) || 0;
                const baseForDiscount = isCod ? subjectsSubtotal : (subtotal + courierCharge);
                discountAmount = Math.max(0, Math.min(discount, baseForDiscount));

                // Calculate payment amount
                if (isCod) {
                    paymentAmount = Math.max(0, subjectsSubtotal - discountAmount);
                } else {
                    paymentAmount = Math.max(0, subtotal + courierCharge - discountAmount);
                }
                $('#payment_amount').val(paymentAmount.toFixed(2));

                updatePaymentFields();
                isUpdatingDiscount = false;
                checkFormValidity();
            });

            // Watch payment amount input
            $('#payment_amount').on('input change', function () {
                if (isUpdatingDiscount) return;

                isUpdatingPayment = true;
                const isCod = $('#is_cod').is(':checked');
                const payment = parseFloat($(this).val()) || 0;
                const baseForPayment = isCod ? subjectsSubtotal : (subtotal + courierCharge);
                paymentAmount = Math.max(0, Math.min(payment, baseForPayment));

                // Calculate discount amount: discount = base - payment
                discountAmount = Math.max(0, baseForPayment - paymentAmount);
                $('#discount_amount').val(discountAmount.toFixed(2));

                updatePaymentFields();
                isUpdatingPayment = false;
                checkFormValidity();
            });

            // Handle admit button click
            $('#admitButton').on('click', function () {
                if ($(this).prop('disabled')) return;

                // Populate confirmation modal
                $('#confirmName').text($('#billing_name').val());
                $('#confirmPhone').text($('#billing_phone').val());
                $('#confirmEmail').text($('#billing_email').val() || '-');

                const division = $('#billing_division_id option:selected').text();
                const district = $('#billing_district_id option:selected').text();
                const thana = $('#billing_thana_id option:selected').text();
                const street = $('#billing_street').val();
                $('#confirmAddress').text(`${street}, ${thana}, ${district}, ${division}`);

                $('#confirmCourse').text($('#course_id option:selected').text());
                $('#confirmSubjects').text(selectedSubjects.length + ' subject(s)');

                const currentSubtotal = subtotal;
                const currentDiscount = parseFloat($('#discount_amount').val()) || 0;
                const currentPayment = parseFloat($('#payment_amount').val()) || 0;
                const currentCourier = parseFloat($('#courier_charge').val()) || 0;
                const isCod = $('#is_cod').is(':checked');
                const currentCod = isCod ? (booksSubtotal + currentCourier) : 0;
                const finalTotal = currentPayment;

                let itemsHtml = '';
                selectedSubjects.forEach(function (selection) {
                    const bookLabel = selection.book_version === 'no_book' ? 'No Book' :
                        selection.book_version.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase());
                    itemsHtml += `
                                                            <div class="mb-2 pb-2 border-bottom">
                                                                <div class="fw-semibold">${selection.subject_name}</div>
                                                                <div class="small text-muted">Subject: ৳${formatPrice(selection.subject_price)}</div>
                                                                ${selection.book_price > 0 ? `
                                                                    <div class="small text-muted">Book (${bookLabel}): ৳${formatPrice(selection.book_price)}</div>
                                                                ` : ''}
                                                                <div class="small fw-semibold mt-1">Subtotal: ৳${formatPrice(selection.total_price)}</div>
                                                            </div>
                                                        `;
                });
                $('#confirmItemsList').html(itemsHtml);

                // Show breakdown in confirmation
                let confirmHtml = `
                                                        <tr>
                                                            <td class="text-muted">Subtotal:</td>
                                                            <td>৳${formatPrice(currentSubtotal)}</td>
                                                        </tr>
                                                    `;
                if (currentCourier > 0 && !isCod) {
                    confirmHtml += `
                                                            <tr>
                                                                <td class="text-muted">Courier Charge:</td>
                                                                <td>৳${formatPrice(currentCourier)}</td>
                                                            </tr>
                                                        `;
                }
                if (currentDiscount > 0) {
                    confirmHtml += `
                                                            <tr>
                                                                <td class="text-muted">Discount:</td>
                                                                <td class="text-danger">-৳${formatPrice(currentDiscount)}</td>
                                                            </tr>
                                                        `;
                }
                $('#confirmPricingDetails').html(confirmHtml);

                if (isCod) {
                    $('#confirmCodRow').show();
                    $('#confirmCod').text('৳' + formatPrice(currentCod));
                    $('#confirmTotalLabel').text('To Pay Now (Admission):');
                } else {
                    $('#confirmCodRow').hide();
                    $('#confirmTotalLabel').text('Total:');
                }

                $('#confirmTotal').text('৳' + formatPrice(finalTotal));

                $('#confirmationModal').modal('show');
            });

            // Handle confirm admit button
            $('#confirmAdmitButton').on('click', function () {
                const $btn = $(this);
                $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Processing...');

                // Prepare form data
                const formData = {
                    billing_name: $('#billing_name').val(),
                    billing_phone: $('#billing_phone').val(),
                    billing_email: $('#billing_email').val() || null,
                    billing_street: $('#billing_street').val(),
                    billing_division_id: $('#billing_division_id').val(),
                    billing_district_id: $('#billing_district_id').val(),
                    billing_thana_id: $('#billing_thana_id').val(),
                    billing_post: $('#billing_post').val() || null,
                    additional_note: $('#additional_note').val() || null,
                    course_id: $('#course_id').val(),
                    batch_id: $('#batch_id').val(),
                    discount_amount: parseFloat($('#discount_amount').val()) || 0,
                    payment_amount: parseFloat($('#payment_amount').val()) || 0,
                    courier_charge: parseFloat($('#courier_charge').val()) || 0,
                    is_cod: $('#is_cod').is(':checked') ? 1 : 0,
                    cod_amount: parseFloat($('#cod_amount').val()) || 0,
                    selected_subjects: selectedSubjects.map(function (s) {
                        return {
                            subject_id: s.subject_id,
                            book_material_id: s.book_material_id,
                            book_version: s.book_version,
                            book_price: s.book_price,
                            subject_price: s.subject_price
                        };
                    })
                };

                $.ajax({
                    url: '{{ route("admin.custom-admission.store") }}',
                    method: 'POST',
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        if (response.success) {
                            $('#confirmationModal').modal('hide');
                            alert('Admission created successfully!');
                            window.location.href = '{{ route("admin.orders.admissions") }}';
                        } else {
                            alert('Error: ' + (response.message || 'Failed to create admission'));
                            $btn.prop('disabled', false).html('<i class="ri-check-line me-1"></i> Confirm & Admit');
                        }
                    },
                    error: function (xhr) {
                        // Clear previous errors
                        $('.form-control').removeClass('is-invalid');
                        $('.invalid-feedback').text('').hide();

                        let errorMsg = 'Failed to create admission';

                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            // Display field-specific errors
                            const errors = xhr.responseJSON.errors;
                            Object.keys(errors).forEach(function (field) {
                                const fieldName = field.replace('billing_', '');
                                const $field = $('#' + field);
                                if ($field.length) {
                                    $field.addClass('is-invalid');
                                    const $feedback = $field.siblings('.invalid-feedback');
                                    if ($feedback.length) {
                                        $feedback.text(errors[field][0]).show();
                                    } else {
                                        // Create feedback element if it doesn't exist
                                        $field.after('<div class="invalid-feedback">' + errors[field][0] + '</div>');
                                    }
                                }
                            });

                            // Show alert with first error or general message
                            const firstError = Object.values(errors)[0];
                            errorMsg = firstError ? firstError[0] : errorMsg;
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        }

                        alert('Error: ' + errorMsg);

                        // Scroll to first error field
                        const $firstError = $('.is-invalid').first();
                        if ($firstError.length) {
                            $('html, body').animate({
                                scrollTop: $firstError.offset().top - 100
                            }, 500);
                        }

                        $btn.prop('disabled', false).html('<i class="ri-check-line me-1"></i> Confirm & Admit');
                    }
                });
            });
        });
    </script>
@endpush