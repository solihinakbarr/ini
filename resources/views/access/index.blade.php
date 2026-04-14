@extends('layouts.app')

@section('title', 'Kelola Akses')

@section('header', 'Kelola Akses')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fas fa-home"></i></a></li>
<li class="breadcrumb-item"><a href="{{ route('roles.index') }}">Roles</a></li>
<li class="breadcrumb-item active">Kelola Akses</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card card-danger card-outline">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title">Kelola Akses Role</h3>
                <div class="card-tools ml-auto">
                    <a href="{{ route('roles.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
                </div>
            </div>
            <div class="card-body">
                @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Pilih Role</label>
                            <select id="roleSelect" class="form-control">
                                <option value="">-- Pilih Role --</option>
                                @foreach($roles as $role)
                                <option value="{{ $role->id }}" data-name="{{ $role->name }}">
                                    {{ $role->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="alert alert-info" id="selectedRoleInfo" style="display:none;">
                            <strong>Role Terpilih: <span id="selectedRoleName"></span></strong>
                        </div>
                    </div>
                </div>

                <div id="permissionsContainer" style="display:none;">
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="mb-2">
                                <button type="button" id="selectAllBtn" class="btn btn-xs btn-success">Select All</button>
                                <button type="button" id="unselectAllBtn" class="btn btn-xs btn-secondary">Unselect All</button>
                                <button type="button" id="savePermissionsBtn" class="btn btn-xs btn-danger float-right">Simpan Perubahan</button>
                            </div>
                            <hr>
                        </div>
                    </div>

                    <div class="row">
                        @foreach($groupedPermissions as $groupName => $groupPermissions)
                        <div class="col-md-12 mb-3">
                            <div class="card card-outline card-danger">
                                <div class="card-header">
                                    <h4 class="card-title">
                                        <i class="fas fa-folder"></i> {{ $groupName }}
                                    </h4>
                                    <div class="card-tools">
                                        <button type="button" class="btn btn-xs btn-success select-group" data-group="{{ $groupName }}">Select All</button>
                                        <button type="button" class="btn btn-xs btn-secondary unselect-group" data-group="{{ $groupName }}">Unselect All</button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        @foreach($groupPermissions as $permission)
                                        <div class="col-md-3 col-sm-4 col-6">
                                            <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success mb-2">
                                                <input type="checkbox"
                                                    class="custom-control-input permission-checkbox"
                                                    id="perm_{{ $permission->id }}"
                                                    value="{{ $permission->name }}"
                                                    data-permission="{{ $permission->name }}">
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
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let currentRoleId = null;
    let rolePermissions = {};

    // Data permission untuk setiap role
    @foreach($roles as $role)
    rolePermissions[{
        {
            $role - > id
        }
    }] = {
        !!json_encode($role - > permissions - > pluck('name') - > toArray()) !!
    };
    @endforeach

    $('#roleSelect').on('change', function() {
        currentRoleId = $(this).val();
        let roleName = $(this).find('option:selected').data('name');

        if (currentRoleId) {
            $('#selectedRoleName').text(roleName);
            $('#selectedRoleInfo').show();
            $('#permissionsContainer').show();

            // Reset semua checkbox
            $('.permission-checkbox').prop('checked', false);

            // Check permission yang dimiliki role
            let permissions = rolePermissions[currentRoleId] || [];
            permissions.forEach(function(perm) {
                $('.permission-checkbox').each(function() {
                    if ($(this).val() === perm) {
                        $(this).prop('checked', true);
                    }
                });
            });
        } else {
            $('#selectedRoleInfo').hide();
            $('#permissionsContainer').hide();
        }
    });

    // Select All Global
    $('#selectAllBtn').on('click', function() {
        $('.permission-checkbox').prop('checked', true);
    });

    // Unselect All Global
    $('#unselectAllBtn').on('click', function() {
        $('.permission-checkbox').prop('checked', false);
    });

    // Select All per group
    $('.select-group').on('click', function() {
        let cardBody = $(this).closest('.card').find('.card-body');
        cardBody.find('.permission-checkbox').prop('checked', true);
    });

    // Unselect All per group
    $('.unselect-group').on('click', function() {
        let cardBody = $(this).closest('.card').find('.card-body');
        cardBody.find('.permission-checkbox').prop('checked', false);
    });

    // Simpan perubahan
    $('#savePermissionsBtn').on('click', function() {
        if (!currentRoleId) {
            alert('Pilih role terlebih dahulu');
            return;
        }

        let selectedPermissions = [];
        $('.permission-checkbox:checked').each(function() {
            selectedPermissions.push($(this).val());
        });

        $.ajax({
            url: '{{ route("access.update") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                role_id: currentRoleId,
                permissions: selectedPermissions
            },
            success: function(response) {
                if (response.success) {
                    // Update data lokal
                    rolePermissions[currentRoleId] = selectedPermissions;
                    alert('Permission berhasil disimpan');
                }
            },
            error: function(xhr) {
                alert('Terjadi kesalahan: ' + xhr.responseText);
            }
        });
    });
</script>
@endpush
@endsection