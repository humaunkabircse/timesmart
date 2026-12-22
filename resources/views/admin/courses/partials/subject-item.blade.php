<div class="card mb-3 subject-item" data-index="{{ $index }}">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0">Subject {{ $index + 1 }}</h6>
        <button type="button" class="btn btn-sm btn-danger" onclick="removeSubject(this)">
            <i class="ri-delete-bin-line"></i> Remove
        </button>
    </div>
    <div class="card-body">
        <div class="row">
            <input type="hidden" name="subjects[{{ $index }}][id]" value="{{ $subject->id }}">
            <div class="col-md-6 mb-3">
                <label class="form-label">Subject Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="subjects[{{ $index }}][name]" value="{{ old("subjects.{$index}.name", $subject->name) }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Subject Price (৳)</label>
                <input type="number" step="0.01" class="form-control" name="subjects[{{ $index }}][price]" value="{{ old("subjects.{$index}.price", $subject->price) }}">
            </div>
            <div class="col-md-12 mb-3">
                <label class="form-label">Description</label>
                <textarea class="form-control" name="subjects[{{ $index }}][description]" rows="2">{{ old("subjects.{$index}.description", $subject->description) }}</textarea>
            </div>
            <div class="col-md-12 mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="subjects[{{ $index }}][is_active]" value="1" {{ old("subjects.{$index}.is_active", $subject->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label">Active</label>
                </div>
            </div>
            <div class="col-md-12">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="form-label mb-0">Books</label>
                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="addBookToSubject({{ $index }})">
                        <i class="ri-add-line me-1"></i> Add Book
                    </button>
                </div>
                <div class="books-container" data-subject-index="{{ $index }}">
                    @php
                        $subjectBooks = $subject->materials()->get();
                    @endphp
                    @if($subjectBooks && $subjectBooks->count() > 0)
                        @foreach($subjectBooks as $bookIndex => $book)
                            <div class="card mb-2 book-item">
                                <div class="card-body">
                                    <div class="row">
                                        <input type="hidden" name="subjects[{{ $index }}][books][{{ $bookIndex }}][id]" value="{{ $book->id }}">
                                        <div class="col-md-4 mb-2">
                                            <label class="form-label">Book Version <span class="text-danger">*</span></label>
                                            <select class="form-select" name="subjects[{{ $index }}][books][{{ $bookIndex }}][book_version]" required>
                                                <option value="">Select Version</option>
                                                <option value="bangla_book" {{ $book->book_version === 'bangla_book' ? 'selected' : '' }}>Bangla</option>
                                                <option value="english_book" {{ $book->book_version === 'english_book' ? 'selected' : '' }}>English</option>
                                                <option value="no_book" {{ $book->book_version === 'no_book' ? 'selected' : '' }}>No Book</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4 mb-2">
                                            <label class="form-label">Book Title</label>
                                            <input type="text" class="form-control" name="subjects[{{ $index }}][books][{{ $bookIndex }}][title]" value="{{ $book->title }}">
                                        </div>
                                        <div class="col-md-4 mb-2">
                                            <label class="form-label">Book Price (৳)</label>
                                            <input type="number" step="0.01" class="form-control" name="subjects[{{ $index }}][books][{{ $bookIndex }}][price]" value="{{ $book->price }}">
                                        </div>
                                        <div class="col-md-12 mb-2">
                                            <label class="form-label">Description</label>
                                            <textarea class="form-control" name="subjects[{{ $index }}][books][{{ $bookIndex }}][description]" rows="2">{{ $book->description }}</textarea>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="subjects[{{ $index }}][books][{{ $bookIndex }}][is_active]" value="1" {{ $book->is_active ? 'checked' : '' }}>
                                                <label class="form-check-label">Active</label>
                                            </div>
                                            <button type="button" class="btn btn-sm btn-danger mt-2" onclick="removeBook(this)">
                                                <i class="ri-delete-bin-line"></i> Remove Book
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

