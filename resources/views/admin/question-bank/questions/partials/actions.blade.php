<a href="{{ route('admin.question-bank-questions.edit', $question) }}" class="btn btn-sm btn-primary me-1">
    <i class="ri-edit-line"></i> Edit
</a>
<button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteQuestionModal"
    data-question-id="{{ $question->id }}"
    data-question-info="{{ $question->category->name ?? 'N/A' }} - [{{ $question->subject->code ?? 'N/A' }}] {{ $question->subject->name ?? 'N/A' }} ({{ $question->year }})">
    <i class="ri-delete-bin-line"></i> Delete
</button>