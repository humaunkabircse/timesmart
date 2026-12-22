@extends('layouts.admin')

@section('title', 'Role Management')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Role Management</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                            <li class="breadcrumb-item active">Roles</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="card-title mb-0">Roles</h4>
                            @can('create role')
                                <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">
                                    <i class="ri-add-line me-1"></i> Create Role
                                </a>
                            @endcan
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped w-100">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Permissions Count</th>
                                        <th>Created At</th>
                                        <th width="150px" class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($roles as $role)
                                        <tr>
                                            <td>{{ $role->name }}</td>
                                            <td>
                                                <span class="badge bg-info">{{ $role->permissions_count }} Permissions</span>
                                            </td>
                                            <td>{{ optional($role->created_at)->format('d M, Y') ?? '—' }}</td>
                                            <td class="text-center">
                                                @if($role->name !== 'Super Admin')
                                                    @can('edit role')
                                                        <a href="{{ route('admin.roles.edit', $role) }}"
                                                            class="btn btn-sm btn-primary me-1">
                                                            <i class="ri-edit-line"></i>
                                                        </a>
                                                    @endcan
                                                    @can('delete role')
                                                        <button type="button" class="btn btn-sm btn-danger delete-role-btn"
                                                            data-role-id="{{ $role->id }}" data-role-name="{{ $role->name }}">
                                                            <i class="ri-delete-bin-line"></i>
                                                        </button>
                                                    @endcan
                                                @else
                                                    <span class="text-muted">System Reserved</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteRoleModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-bottom-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center p-4">
                    <div class="mb-4">
                        <div class="avatar-md mx-auto mb-4">
                            <div class="avatar-title bg-danger-subtle text-danger rounded-circle display-5">
                                <i class="ri-delete-bin-line"></i>
                            </div>
                        </div>
                        <h4 class="mb-2">Delete Role</h4>
                        <p class="text-muted mb-4">Are you sure you want to delete this role? This action cannot be undone.
                        </p>
                        <div class="alert alert-warning mb-0" role="alert">
                            <strong id="roleNameText"></strong>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-center border-top-0 pt-0">
                    <form id="deleteRoleForm" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Yes, Delete It</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function () {
                $('.delete-role-btn').on('click', function () {
                    const roleId = $(this).data('role-id');
                    const roleName = $(this).data('role-name');

                    $('#roleNameText').text(roleName);
                    $('#deleteRoleForm').attr('action', '{{ url("admin/roles") }}/' + roleId);

                    new bootstrap.Modal(document.getElementById('deleteRoleModal')).show();
                });

                $('#deleteRoleForm').on('submit', function (e) {
                    e.preventDefault();
                    $.ajax({
                        url: $(this).attr('action'),
                        type: 'POST',
                        data: $(this).serialize(),
                        success: function (response) {
                            location.reload();
                        },
                        error: function (xhr) {
                            alert(xhr.responseJSON.message || 'Error deleting role');
                        }
                    });
                });
            });
        </script>
    @endpush
@endsection