@extends('layouts.app')

@section('title', 'Roles')

@section('header', 'Roles')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fas fa-home"></i></a></li>
<li class="breadcrumb-item active">Roles</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card card-danger card-outline">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title">Daftar Roles</h3>
                <div class="card-tools ml-auto">
                    @can('Role Create')
                    <a href="{{ route('roles.create') }}" class="btn btn-danger btn-sm">Tambah Role</a>
                    @endcan
                </div>
            </div>
            <div class="card-body">
                @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nama Role</th>
                                <th>Guard Name</th>
                                <th>Jumlah Permission</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($roles as $role)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    {{ $role->name }}
                                    @if(in_array($role->name, ['Superadmin', 'Administrator', 'Admin', 'Trainer', 'Employee', 'User']))
                                    <span class="badge badge-info ml-2">Default</span>
                                    @endif
                                </td>
                                <td>{{ $role->guard_name }}</td>
                                <td>{{ $role->permissions->count() }} Permissions</span></td>
                                <td>
                                    @can('Role Edit')
                                    <a href="{{ route('roles.edit', $role->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    @endcan

                                    @can('Role Edit')
                                    <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#accessModal{{ $role->id }}">
                                        Access
                                    </button>
                                    @endcan

                                    @can('Role Delete')
                                    @if(!in_array($role->name, ['Superadmin', 'Administrator', 'Admin', 'Trainer', 'Employee', 'User']))
                                    <form action="{{ route('roles.destroy', $role->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus role ini?')">Hapus</button>
                                    </form>
                                    @else
                                    <button class="btn btn-secondary btn-sm" disabled>Hapus</button>
                                    @endif
                                    @endcan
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

{{-- Modal untuk setiap role --}}
@foreach($roles as $role)
<div class="modal fade" id="accessModal{{ $role->id }}" tabindex="-1" role="dialog" aria-labelledby="accessModalLabel{{ $role->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="accessModalLabel{{ $role->id }}">
                    <i class="fas fa-key"></i> Kelola Akses - {{ $role->name }}
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('roles.permissions.update', $role->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body" style="max-height: 500px; overflow-y: auto;">
                    @php
                    // Kelompokkan permission berdasarkan prefix
                    $groupedPerms = [];
                    foreach($permissions as $perm) {
                    $parts = explode(' ', $perm->name);
                    $group = ucfirst($parts[0]);
                    $groupedPerms[$group][] = $perm;
                    }
                    ksort($groupedPerms);
                    @endphp

                    @foreach($groupedPerms as $groupName => $groupPermissions)
                    <div class="card card-outline card-danger mb-3">
                        <div class="card-header">
                            <h4 class="card-title">
                                <i class="fas fa-folder"></i> {{ $groupName }}
                            </h4>
                            <div class="card-tools">
                                <button type="button" class="btn btn-xs btn-success select-group-{{ $role->id }}" data-group="{{ $groupName }}">Select All</button>
                                <button type="button" class="btn btn-xs btn-secondary unselect-group-{{ $role->id }}" data-group="{{ $groupName }}">Unselect All</button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @foreach($groupPermissions as $perm)
                                <div class="col-md-4 col-sm-6">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success mb-2">
                                        <input type="checkbox"
                                            class="custom-control-input"
                                            id="perm_{{ $role->id }}_{{ $perm->id }}"
                                            name="permissions[]"
                                            value="{{ $perm->name }}"
                                            {{ $role->hasPermissionTo($perm->name) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="perm_{{ $role->id }}_{{ $perm->id }}">{{ $perm->name }}</label>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-danger">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

@push('scripts')
<script>
    @foreach($roles as $role)
    // Select All per group untuk modal role {{ $role->id }}
    $('.select-group-{{ $role->id }}').on('click', function() {
        var cardBody = $(this).closest('.card').find('.card-body');
        cardBody.find('input[type="checkbox"]').prop('checked', true);
    });

    $('.unselect-group-{{ $role->id }}').on('click', function() {
        var cardBody = $(this).closest('.card').find('.card-body');
        cardBody.find('input[type="checkbox"]').prop('checked', false);
    });
    @endforeach
</script>
@endpush
@endsection