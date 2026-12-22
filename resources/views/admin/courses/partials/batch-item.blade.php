<div class="card mb-3 batch-item" data-index="{{ $index }}">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0">Batch {{ $index + 1 }}</h6>
        <button type="button" class="btn btn-sm btn-danger" onclick="removeBatch(this)">
            <i class="ri-delete-bin-line"></i> Remove
        </button>
    </div>
    <div class="card-body">
        <div class="row">
            <input type="hidden" name="batches[{{ $index }}][id]" value="{{ $batch->id }}">
            <div class="col-md-6 mb-3">
                <label class="form-label">Batch Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="batches[{{ $index }}][name]" value="{{ old("batches.{$index}.name", $batch->name) }}" required placeholder="e.g., Batch 1, January 2024">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Price (৳)</label>
                <input type="number" step="0.01" class="form-control" name="batches[{{ $index }}][price]" value="{{ old("batches.{$index}.price", $batch->price) }}">
            </div>
            <div class="col-md-12 mb-3">
                <label class="form-label">Description</label>
                <textarea class="form-control" name="batches[{{ $index }}][description]" rows="2">{{ old("batches.{$index}.description", $batch->description) }}</textarea>
            </div>
            <div class="col-md-12 mb-3">
                <label class="form-label">Batch Image/Thumbnail</label>
                @if($batch->image)
                    <div class="mb-2">
                        <img src="{{ Storage::url($batch->image) }}" alt="Current image" class="img-thumbnail" style="max-height: 150px;">
                        <p class="small text-muted">Current image</p>
                    </div>
                @endif
                <div class="mb-2">
                    <button type="button" class="btn btn-sm btn-outline-info" onclick="openImageLibrary({{ $index }})">
                        <i class="ri-image-line me-1"></i> Select from Library
                    </button>
                </div>
                <input type="hidden" name="batches[{{ $index }}][image_from_library]" id="batch_image_library_{{ $index }}" value="{{ $batch->image }}">
                <input type="file" class="form-control" name="batches[{{ $index }}][image]" accept="image/*">
                <small class="form-text text-muted">You can select an existing image from library or upload a new one</small>
                <div id="batch_image_preview_{{ $index }}" class="mt-2">
                    @if($batch->image)
                        <img src="{{ Storage::url($batch->image) }}" class="img-thumbnail" style="max-height: 150px;">
                        <p class="small text-muted mt-1">Current: {{ $batch->image }}</p>
                    @endif
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Start Date</label>
                <input type="date" class="form-control" name="batches[{{ $index }}][start_date]" value="{{ old("batches.{$index}.start_date", $batch->start_date ? $batch->start_date->format('Y-m-d') : '') }}">
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">End Date</label>
                <input type="date" class="form-control" name="batches[{{ $index }}][end_date]" value="{{ old("batches.{$index}.end_date", $batch->end_date ? $batch->end_date->format('Y-m-d') : '') }}">
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Enrollment Start</label>
                <input type="date" class="form-control" name="batches[{{ $index }}][enrollment_start_date]" value="{{ old("batches.{$index}.enrollment_start_date", $batch->enrollment_start_date ? $batch->enrollment_start_date->format('Y-m-d') : '') }}">
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Enrollment End</label>
                <input type="date" class="form-control" name="batches[{{ $index }}][enrollment_end_date]" value="{{ old("batches.{$index}.enrollment_end_date", $batch->enrollment_end_date ? $batch->enrollment_end_date->format('Y-m-d') : '') }}">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Max Students</label>
                <input type="number" class="form-control" name="batches[{{ $index }}][max_students]" value="{{ old("batches.{$index}.max_students", $batch->max_students) }}">
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-check mt-4">
                    <input class="form-check-input" type="checkbox" name="batches[{{ $index }}][is_active]" value="1" {{ old("batches.{$index}.is_active", $batch->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label">Active</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="batches[{{ $index }}][is_open_for_enrollment]" value="1" {{ old("batches.{$index}.is_open_for_enrollment", $batch->is_open_for_enrollment) ? 'checked' : '' }}>
                    <label class="form-check-label">Open for Enrollment</label>
                </div>
            </div>
            <div class="col-md-12">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="form-label mb-0">Batch Contents (Books/Videos/Documents)</label>
                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="addContentToBatch({{ $index }})">
                        <i class="ri-add-line me-1"></i> Add Content
                    </button>
                </div>
                <div class="contents-container" data-batch-index="{{ $index }}">
                    @php
                        $batchContents = $batch->contents()->get();
                    @endphp
                    @if($batchContents && $batchContents->count() > 0)
                        @foreach($batchContents as $contentIndex => $content)
                            <div class="card mb-2 content-item">
                                <div class="card-body">
                                    <div class="row">
                                        <input type="hidden" name="batches[{{ $index }}][contents][{{ $contentIndex }}][id]" value="{{ $content->id }}">
                                        <div class="col-md-4 mb-2">
                                            <label class="form-label">Content Type <span class="text-danger">*</span></label>
                                            <select class="form-select" name="batches[{{ $index }}][contents][{{ $contentIndex }}][type]" required>
                                                <option value="book" {{ $content->type === 'book' ? 'selected' : '' }}>Book</option>
                                                <option value="video" {{ $content->type === 'video' ? 'selected' : '' }}>Video</option>
                                                <option value="document" {{ $content->type === 'document' ? 'selected' : '' }}>Document</option>
                                                <option value="content" {{ $content->type === 'content' ? 'selected' : '' }}>Content</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4 mb-2">
                                            <label class="form-label">Title <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="batches[{{ $index }}][contents][{{ $contentIndex }}][title]" value="{{ $content->title }}" required>
                                        </div>
                                        <div class="col-md-4 mb-2">
                                            <label class="form-label">Version (for books)</label>
                                            <select class="form-select" name="batches[{{ $index }}][contents][{{ $contentIndex }}][version]">
                                                <option value="">Select Version</option>
                                                <option value="bangla" {{ $content->version === 'bangla' ? 'selected' : '' }}>Bangla</option>
                                                <option value="english" {{ $content->version === 'english' ? 'selected' : '' }}>English</option>
                                                <option value="both" {{ $content->version === 'both' ? 'selected' : '' }}>Both</option>
                                            </select>
                                        </div>
                                        <div class="col-md-12 mb-2">
                                            <label class="form-label">Description</label>
                                            <textarea class="form-control" name="batches[{{ $index }}][contents][{{ $contentIndex }}][description]" rows="2">{{ $content->description }}</textarea>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="form-label">File</label>
                                            @if($content->file_path)
                                                <div class="mb-2">
                                                    <p class="small text-muted">Current file: <a href="{{ Storage::url($content->file_path) }}" target="_blank">{{ basename($content->file_path) }}</a></p>
                                                </div>
                                            @endif
                                            <div class="mb-2">
                                                <button type="button" class="btn btn-sm btn-outline-info" onclick="openFileLibrary({{ $index }}, {{ $contentIndex }})">
                                                    <i class="ri-folder-line me-1"></i> Select from Library
                                                </button>
                                            </div>
                                            <input type="hidden" name="batches[{{ $index }}][contents][{{ $contentIndex }}][file_from_library]" id="content_file_library_{{ $index }}_{{ $contentIndex }}" value="{{ $content->file_path }}">
                                            <input type="file" class="form-control" name="batches[{{ $index }}][contents][{{ $contentIndex }}][file]" accept=".pdf,.doc,.docx,.mp4,.avi">
                                            <small class="form-text text-muted">You can select an existing file from library or upload a new one</small>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="form-label">URL (for videos/external links)</label>
                                            <input type="url" class="form-control" name="batches[{{ $index }}][contents][{{ $contentIndex }}][url]" value="{{ $content->url }}">
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="batches[{{ $index }}][contents][{{ $contentIndex }}][is_active]" value="1" {{ $content->is_active ? 'checked' : '' }}>
                                                <label class="form-check-label">Active</label>
                                            </div>
                                            <button type="button" class="btn btn-sm btn-danger mt-2" onclick="removeContent(this)">
                                                <i class="ri-delete-bin-line"></i> Remove Content
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

