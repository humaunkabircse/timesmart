@extends('layouts.admin')

@section('title', 'Edit Routine')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Edit Class Routine</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                            <li class="breadcrumb-item"><a
                                    href="{{ route('admin.batches.index', ['course' => $batch->course_id]) }}">Batches</a>
                            </li>
                            <li class="breadcrumb-item"><a
                                    href="{{ route('admin.batches.routines.index', $batch) }}">Routines</a></li>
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
                        <h4 class="card-title mb-0">Edit Routine</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.batches.routines.update', [$batch, $routine]) }}" method="POST"
                            id="routineForm">
                            @csrf
                            @method('PUT')

                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label for="subject_id" class="form-label">Subject</label>
                                    <select class="form-select @error('subject_id') is-invalid @enderror" id="subject_id"
                                        name="subject_id">
                                        <option value="">Batch Level (No Subject)</option>
                                        @foreach($subjects as $s)
                                            <option value="{{ $s->id }}" {{ old('subject_id', $routine->subject_id) == $s->id ? 'selected' : '' }}>
                                                {{ $s->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('subject_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="class_date" class="form-label">Class Date <span
                                            class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('class_date') is-invalid @enderror"
                                        id="class_date" name="class_date"
                                        value="{{ old('class_date', $routine->class_date->format('Y-m-d')) }}" required>
                                    @error('class_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="start_time" class="form-label">Start Time <span
                                            class="text-danger">*</span></label>
                                    <input type="time" class="form-control @error('start_time') is-invalid @enderror"
                                        id="start_time" name="start_time"
                                        value="{{ old('start_time', \Carbon\Carbon::parse($routine->start_time)->format('H:i')) }}"
                                        required>
                                    @error('start_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="end_time" class="form-label">End Time</label>
                                    <input type="time" class="form-control @error('end_time') is-invalid @enderror"
                                        id="end_time" name="end_time"
                                        value="{{ old('end_time', $routine->end_time ? \Carbon\Carbon::parse($routine->end_time)->format('H:i') : '') }}">
                                    @error('end_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="class_link" class="form-label">Class Link</label>
                                    <input type="url" class="form-control @error('class_link') is-invalid @enderror"
                                        id="class_link" name="class_link"
                                        value="{{ old('class_link', $routine->class_link) }}"
                                        placeholder="https://zoom.us/j/...">
                                    @error('class_link')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="instructions" class="form-label">Instructions</label>
                                    <input type="text" class="form-control @error('instructions') is-invalid @enderror"
                                        id="instructions" name="instructions"
                                        value="{{ old('instructions', $routine->instructions) }}">
                                    @error('instructions')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label for="video_link" class="form-label">Class Video Link</label>
                                    <input type="url" class="form-control @error('video_link') is-invalid @enderror"
                                        id="video_link" name="video_link"
                                        value="{{ old('video_link', $routine->video_link) }}"
                                        placeholder="YouTube or Google Drive link">
                                    @error('video_link')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">YouTube or Google Drive video link for class
                                        recording</small>
                                </div>
                            </div>


                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select @error('status') is-invalid @enderror" id="status"
                                        name="status">
                                        <option value="scheduled" {{ old('status', $routine->status) == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                                        <option value="ongoing" {{ old('status', $routine->status) == 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                                        <option value="completed" {{ old('status', $routine->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="cancelled" {{ old('status', $routine->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <div class="form-check form-switch">
                                        <input
                                            class="form-check-input"
                                            type="checkbox"
                                            id="is_cancelled"
                                            {{ old('status', $routine->status) == 'cancelled' ? 'checked' : '' }}
                                        />
                                        <label class="form-check-label" for="is_cancelled">
                                            <i class="ri-close-circle-line text-danger"></i> Mark as Cancelled
                                        </label>
                                    </div>
                                    <small class="form-text text-muted d-block mt-1">
                                        <i class="ri-information-line"></i> Check this to cancel the class and provide a reason.
                                    </small>
                                </div>
                            </div>

                            <div class="row mb-3" id="cancellation_reason_container" style="display: none;">
                                <div class="col-md-12">
                                    <label for="cancellation_reason" class="form-label">
                                        Cancellation Reason <span class="text-danger" id="reason_required">*</span>
                                    </label>
                                    <textarea class="form-control @error('cancellation_reason') is-invalid @enderror"
                                        id="cancellation_reason" name="cancellation_reason" rows="3"
                                        placeholder="Please provide a reason for cancelling this class. This will be visible to students.">{{ old('cancellation_reason', $routine->cancellation_reason) }}</textarea>
                                    @error('cancellation_reason')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">This reason will be displayed to students.</small>
                                </div>
                            </div>

                            <div class="mt-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="ri-save-line me-1"></i> Update Routine
                                </button>
                                <a href="{{ route('admin.batches.routines.index', $batch) }}" class="btn btn-secondary">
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
<script>
    (function() {
        'use strict';
        
        document.addEventListener('DOMContentLoaded', function () {
            const statusSelect = document.getElementById('status');
            const cancelledCheckbox = document.getElementById('is_cancelled');
            const reasonContainer = document.getElementById('cancellation_reason_container');
            const reasonTextarea = document.getElementById('cancellation_reason');
            const routineForm = document.getElementById('routineForm');

            if (!statusSelect || !cancelledCheckbox || !reasonContainer || !reasonTextarea || !routineForm) {
                console.error('Required elements not found');
                return;
            }

            function toggleReason() {
                const isCancelled = cancelledCheckbox.checked;
                console.log('Cancelled status:', isCancelled);
                
                if (isCancelled) {
                    reasonContainer.style.display = 'block';
                    reasonTextarea.setAttribute('required', 'required');
                    statusSelect.value = 'cancelled';
                } else {
                    reasonContainer.style.display = 'none';
                    reasonTextarea.removeAttribute('required');
                    reasonTextarea.value = '';
                    // Reset to scheduled if unchecking cancelled
                    if (statusSelect.value === 'cancelled') {
                        statusSelect.value = 'scheduled';
                    }
                }
            }

            // Sync checkbox when dropdown changes
            statusSelect.addEventListener('change', function() {
                if (this.value === 'cancelled') {
                    cancelledCheckbox.checked = true;
                } else {
                    cancelledCheckbox.checked = false;
                }
                toggleReason();
            });

            // Handle checkbox changes
            cancelledCheckbox.addEventListener('change', toggleReason);
            
            toggleReason(); // Initial check

            // Form validation
            routineForm.addEventListener('submit', function(e) {
                if (cancelledCheckbox.checked && !reasonTextarea.value.trim()) {
                    e.preventDefault();
                    reasonTextarea.classList.add('is-invalid');
                    
                    // Create or update error message
                    let errorDiv = reasonTextarea.nextElementSibling;
                    if (!errorDiv || !errorDiv.classList.contains('invalid-feedback')) {
                        errorDiv = document.createElement('div');
                        errorDiv.className = 'invalid-feedback';
                        errorDiv.style.display = 'block';
                        reasonTextarea.parentNode.appendChild(errorDiv);
                    }
                    errorDiv.textContent = 'Cancellation reason is required when class is cancelled.';
                    errorDiv.style.display = 'block';
                    
                    // Scroll to the error
                    reasonContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    return false;
                }
            });

            // Remove error on input
            reasonTextarea.addEventListener('input', function() {
                this.classList.remove('is-invalid');
            });
        });
    })();
</script>
@endpush