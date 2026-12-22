<div class="d-flex gap-1">
    <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-success" title="View Details">
        <i class="ri-eye-line"></i>
    </a>
    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-primary" title="Edit">
        <i class="ri-edit-line"></i>
    </a>
    <button type="button" class="btn btn-sm btn-info change-password-btn" data-user-id="{{ $user->id }}"
        data-user-name="{{ $user->name }}" title="Change Password">
        <i class="ri-lock-password-line"></i>
    </button>
    <button type="button" class="btn btn-sm btn-danger delete-user-btn" data-user-id="{{ $user->id }}"
        data-user-name="{{ $user->name }}" title="Delete">
        <i class="ri-delete-bin-line"></i>
    </button>
</div>