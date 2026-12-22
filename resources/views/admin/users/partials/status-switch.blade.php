<div class="form-check form-switch">
    <input
        type="checkbox"
        class="form-check-input status-switch"
        data-user-id="{{ $user->id }}"
        data-user-name="{{ $user->name }}"
        data-current-status="{{ $user->status }}"
        {{ $user->status === 'active' ? 'checked' : '' }}
    />
    <label class="form-check-label">
        <span class="badge {{ $user->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
            {{ $user->status === 'active' ? 'Active' : 'Inactive' }}
        </span>
    </label>
</div>

