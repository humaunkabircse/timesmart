@extends('layouts.admin')

@section('title', 'Edit Role')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Edit Role</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.roles.index') }}">Roles</a></li>
                            <li class="breadcrumb-item active">Edit</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.roles.update', $role) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="name" class="form-label">Role Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                                    name="name" value="{{ old('name', $role->name) }}" placeholder="Enter role name"
                                    required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="mb-0">Permissions</h5>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="selectAll">
                                        <label class="form-check-label" for="selectAll">Select All Permissions</label>
                                    </div>
                                </div>

                                <div class="row">
                                    @foreach($permissions as $group => $groupPermissions)
                                        <div class="col-md-4 mb-4">
                                            <div class="card h-100 border shadow-none mb-0">
                                                <div class="card-header bg-light py-2">
                                                    <div class="form-check mb-0">
                                                        @php
                                                            $allGroupPerms = $groupPermissions->pluck('id')->toArray();
                                                            $isGroupChecked = count(array_intersect($allGroupPerms, $rolePermissions)) === count($allGroupPerms);
                                                        @endphp
                                                        <input class="form-check-input select-group" type="checkbox"
                                                            id="group-{{ Str::slug($group) }}" {{ $isGroupChecked ? 'checked' : '' }}>
                                                        <label class="form-check-label fw-bold"
                                                            for="group-{{ Str::slug($group) }}">
                                                            {{ $group }}
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="card-body py-2">
                                                    @foreach($groupPermissions as $permission)
                                                        <div class="form-check mb-2">
                                                            <input class="form-check-input permission-checkbox" type="checkbox"
                                                                name="permissions[]" value="{{ $permission->id }}"
                                                                id="perm-{{ $permission->id }}" {{ in_array($permission->id, old('permissions', $rolePermissions)) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="perm-{{ $permission->id }}">
                                                                {{ $permission->name }}
                                                            </label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                @error('permissions')
                                    <div class="text-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="card-footer text-end">
                            <a href="{{ route('admin.roles.index') }}" class="btn btn-light">Cancel</a>
                            <button type="submit" class="btn btn-primary">Update Role</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function () {
                // Initial Select All check
                updateSelectAll();

                // Select All
                $('#selectAll').on('change', function () {
                    $('.permission-checkbox, .select-group').prop('checked', $(this).is(':checked'));
                });

                // Group Select
                $('.select-group').on('change', function () {
                    $(this).closest('.card').find('.permission-checkbox').prop('checked', $(this).is(':checked'));
                    updateSelectAll();
                });

                // Individual Checkbox
                $('.permission-checkbox').on('change', function () {
                    const groupCard = $(this).closest('.card');
                    const allInGroup = groupCard.find('.permission-checkbox').length;
                    const checkedInGroup = groupCard.find('.permission-checkbox:checked').length;
                    groupCard.find('.select-group').prop('checked', allInGroup === checkedInGroup);
                    updateSelectAll();
                });

                function updateSelectAll() {
                    const allPermissions = $('.permission-checkbox').length;
                    const checkedPermissions = $('.permission-checkbox:checked').length;
                    $('#selectAll').prop('checked', allPermissions === checkedPermissions && allPermissions > 0);
                }
            });
        </script>
    @endpush
@endsection