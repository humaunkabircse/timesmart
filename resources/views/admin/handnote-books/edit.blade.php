@extends('layouts.admin')

@section('title', 'Edit Handnote Book')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Edit Book: {{ $handnote->title }}</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.handnotes.index') }}">Handnotes</a></li>
                            <li class="breadcrumb-item"><a
                                    href="{{ route('admin.handnotes.books.index', $handnote) }}">Books</a></li>
                            <li class="breadcrumb-item active">Edit</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Edit Book</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.books.update', $handnoteBook) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <!-- Subject selection -->
                                <div class="col-md-12 mb-3">
                                    <label for="subject_id" class="form-label">
                                        Subject <span class="text-danger">*</span>
                                    </label>
                                    <select id="subject_id" name="subject_id" class="form-select" required>
                                        <option value="">Select Subject</option>
                                        @foreach($subjects as $subject)
                                            <option value="{{ $subject->id }}" {{ old('subject_id', $handnoteBook->subject_id) == $subject->id ? 'selected' : '' }}>
                                                {{ $subject->name }} ({{ $subject->code }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('subject_id')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 mb-3">
                                    <hr>
                                    <h5 class="text-primary">Version Details</h5>
                                    <p class="text-muted small">Handnote Type:
                                        <strong>{{ ucfirst(str_replace('_', ' ', $handnote->type)) }}</strong>.
                                        Select which version you want to update below.
                                    </p>
                                </div>

                                <!-- Version Selection -->
                                <div class="col-md-4 mb-3">
                                    <label for="version" class="form-label">
                                        Version <span class="text-danger">*</span>
                                    </label>
                                    <select id="version" name="version" class="form-select" required>
                                        <option value="bangla" {{ old('version') === 'bangla' ? 'selected' : '' }}>Bangla
                                        </option>
                                        <option value="english" {{ old('version') === 'english' ? 'selected' : '' }}>English
                                        </option>
                                    </select>
                                    <small class="text-info mt-1 d-block"><i class="ri-information-line"></i> Selecting a
                                        version will load its current details.</small>
                                    @error('version')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Price -->
                                <div class="col-md-4 mb-3">
                                    <label for="price" class="form-label">
                                        Price <span class="text-danger">*</span>
                                    </label>
                                    <input id="price" name="price" type="number" step="0.01" min="0" required
                                        class="form-control" placeholder="0.00" value="{{ old('price') }}" />
                                    @error('price')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- PDF Path (only for soft_copy) -->
                                @if($handnote->type === 'soft_copy')
                                    <div class="col-md-4 mb-3" id="pdf-field">
                                        <label for="pdf_path" class="form-label">
                                            PDF File
                                            <span class="text-muted">(Optional - leave empty to keep current)</span>
                                        </label>
                                        <div id="current-pdf-info" class="mb-2" style="display: none;">
                                            <a href="#" id="view-pdf-link" target="_blank" class="btn btn-sm btn-info">
                                                <i class="ri-file-pdf-line"></i> View Current PDF
                                            </a>
                                        </div>
                                        <input id="pdf_path" name="pdf_path" type="file" accept=".pdf" class="form-control" />
                                        @error('pdf_path')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endif

                                <!-- Sample Copy (optional preview PDF) -->
                                <div class="col-md-4 mb-3">
                                    <label for="sample_copy" class="form-label">
                                        Sample Copy
                                        <span class="text-muted">(Optional - leave empty to keep current)</span>
                                    </label>
                                    <div id="current-sample-info" class="mb-2" style="display: none;">
                                        <a href="#" id="view-sample-link" target="_blank" class="btn btn-sm btn-outline-success">
                                            <i class="ri-file-pdf-line"></i> View Current Sample
                                        </a>
                                    </div>
                                    <input id="sample_copy" name="sample_copy" type="file" accept=".pdf" class="form-control" />
                                    <small class="form-text text-muted d-block mt-1">
                                        Upload a preview PDF for customers. Max size: 10MB.
                                    </small>
                                    @error('sample_copy')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Is Active -->
                                <div class="col-md-12 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active"
                                            value="1" {{ old('is_active', $handnoteBook->is_active) ? 'checked' : '' }} />
                                        <label class="form-check-label" for="is_active">
                                            Book Status (Active)
                                        </label>
                                    </div>
                                </div>

                                @if($handnote->type === 'soft_copy')
                                <!-- Allow PDF Download -->
                                <div class="col-md-12 mb-3">
                                    <div class="border border-primary border-opacity-25 rounded p-3 bg-primary-subtle">
                                        <div class="form-check form-switch form-switch-lg">
                                            <input class="form-check-input" type="checkbox" id="is_downloadable" name="is_downloadable"
                                                value="1" />
                                            <label class="form-check-label fw-semibold" for="is_downloadable">
                                                <i class="ri-download-cloud-line me-1 text-primary"></i> Allow PDF Download
                                            </label>
                                        </div>
                                        <small class="form-text text-muted d-block mt-2">
                                            <i class="ri-information-line"></i> When enabled, students who purchased this version can download the PDF from their panel. Disabled by default — they can still read online.
                                        </small>
                                    </div>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label for="purchase_instruction" class="form-label">
                                        Purchase instruction <span class="text-muted">(Optional)</span>
                                    </label>
                                    <textarea id="purchase_instruction" name="purchase_instruction" rows="3" class="form-control"
                                        placeholder="e.g. PDF password: abc123">{{ old('purchase_instruction') }}</textarea>
                                    <small class="form-text text-muted d-block mt-1">
                                        Shown only to students who purchased this version. Snapshotted at purchase time — changing it later does not affect existing buyers.
                                    </small>
                                </div>
                                @endif
                            </div>

                            <!-- Form Actions -->
                            <div class="row mt-4">
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="ri-save-line me-1"></i> Update Book
                                    </button>
                                    <a href="{{ route('admin.handnotes.books.index', $handnote) }}" class="btn btn-light">
                                        <i class="ri-close-line me-1"></i> Cancel
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const versions = @json($handnoteBook->versions);
                const versionSelect = document.getElementById('version');
                const priceInput = document.getElementById('price');
                const pdfFileInfo = document.getElementById('current-pdf-info');
                const pdfLink = document.getElementById('view-pdf-link');
                const sampleFileInfo = document.getElementById('current-sample-info');
                const sampleLink = document.getElementById('view-sample-link');
                const downloadableCheckbox = document.getElementById('is_downloadable');
                const purchaseInstructionInput = document.getElementById('purchase_instruction');

                function updateVersionDetails() {
                    const selectedVersion = versionSelect.value;
                    const versionData = versions.find(v => v.version === selectedVersion);

                    if (versionData) {
                        priceInput.value = versionData.price;
                        if (versionData.pdf_path) {
                            pdfFileInfo.style.display = 'block';
                            pdfLink.href = '{{ url("admin/books/".$handnoteBook->id) }}/versions/' + selectedVersion + '/pdf';
                        } else {
                            pdfFileInfo.style.display = 'none';
                        }
                        if (versionData.sample_copy_path) {
                            sampleFileInfo.style.display = 'block';
                            sampleLink.href = '{{ Storage::url("") }}' + '/' + versionData.sample_copy_path;
                        } else {
                            sampleFileInfo.style.display = 'none';
                        }
                        if (downloadableCheckbox) {
                            downloadableCheckbox.checked = !!versionData.is_downloadable;
                        }
                        if (purchaseInstructionInput) {
                            purchaseInstructionInput.value = versionData.purchase_instruction || '';
                        }
                    } else {
                        priceInput.value = '';
                        pdfFileInfo.style.display = 'none';
                        sampleFileInfo.style.display = 'none';
                        if (downloadableCheckbox) {
                            downloadableCheckbox.checked = false;
                        }
                        if (purchaseInstructionInput) {
                            purchaseInstructionInput.value = '';
                        }
                    }
                }

                versionSelect.addEventListener('change', updateVersionDetails);

                // Initialize on page load
                updateVersionDetails();
            });
        </script>
    @endpush
@endsection