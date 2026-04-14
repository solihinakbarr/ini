@extends('layouts.app')

@section('title', 'Edit Role')

@section('header', 'Edit Role')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fas fa-home"></i></a></li>
<li class="breadcrumb-item"><a href="{{ route('roles.index') }}">Roles</a></li>
<li class="breadcrumb-item active">Edit Role</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-danger card-outline">
            <div class="card-header">
                <h3 class="card-title">Form Edit Role</h3>
            </div>
            <form action="{{ route('roles.update', $role->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="form-group">
                        <label for="name">Nama Role</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $role->name) }}" required>
                    </div>

                    <div class="form-group">
                        <label>Permissions</label>
                        @php
                        $groupedPermissions = [];
                        foreach($permissions as $permission) {
                        $parts = explode(' ', $permission->name);
                        $group = ucfirst($parts[0]);
                        $groupedPermissions[$group][] = $permission;
                        }
                        ksort($groupedPermissions);
                        @endphp

                        @foreach($groupedPermissions as $groupName => $groupPermissions)
                        <div class="card card-outline card-danger mb-2">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <a data-toggle="collapse" href="#collapseGroup{{ $loop->index }}">
                                        <i class="fas fa-folder"></i> {{ $groupName }}
                                        <span class="badge badge-info">{{ count($groupPermissions) }} permission</span>
                                    </a>
                                </h3>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-xs btn-success select-all-group" data-group="group{{ $loop->index }}">Select All</button>
                                    <button type="button" class="btn btn-xs btn-secondary unselect-all-group" data-group="group{{ $loop->index }}">Unselect All</button>
                                </div>
                            </div>
                            <div id="collapseGroup{{ $loop->index }}" class="collapse">
                                <div class="card-body">
                                    <div class="row">
                                        @foreach($groupPermissions as $permission)
                                        <div class="col-md-3">
                                            <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success mb-2">
                                                <input type="checkbox" class="custom-control-input permission-checkbox" id="perm_{{ $permission->id }}" name="permissions[]" value="{{ $permission->name }}"
                                                    data-group="group{{ $loop->parent->index }}"
                                                    {{ in_array($permission->name, $rolePermissions) ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="perm_{{ $permission->id }}">{{ $permission->name }}</label>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-danger">Update</button>
                    <a href="{{ route('roles.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        // Select All per group
        $('.select-all-group').on('click', function() {
            var group = $(this).data('group');
            $('.permission-checkbox[data-group="' + group + '"]').prop('checked', true);
        });

        // Unselect All per group
        $('.unselect-all-group').on('click', function() {
            var group = $(this).data('group');
            $('.permission-checkbox[data-group="' + group + '"]').prop('checked', false);
        });
    });
</script>
@endpush
@endsection