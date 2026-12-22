@if($handnote->type === 'soft_copy')
    <form method="POST"
        action="{{ route('admin.books.versions.downloadable', ['book' => $book, 'version' => $version->version]) }}"
        class="version-download-form">
        @csrf
        @method('PATCH')
        <div class="form-check form-switch form-switch-md mb-0">
            <input class="form-check-input" type="checkbox" name="is_downloadable" value="1"
                {{ $version->is_downloadable ? 'checked' : '' }}
                onchange="this.form.submit()"
                title="Allow students to download this PDF from their panel">
            <label class="form-check-label small text-nowrap">
                {{ $version->is_downloadable ? 'On' : 'Off' }}
            </label>
        </div>
    </form>
@else
    <span class="text-muted small">—</span>
@endif
