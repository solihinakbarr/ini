{{-- resources/views/roles/create.blade.php --}}

@extends('layouts.app')

@section('title', 'Tambah Role')

@section('header', 'Tambah Role')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fas fa-home"></i></a></li>
<li class="breadcrumb-item"><a href="{{ route('roles.index') }}">Roles</a></li>
<li class="breadcrumb-item active">Tambah Role</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-danger card-outline">
            <div class="card-header">
                <h3 class="card-title">Form Tambah Role</h3>
            </div>
            <form action="{{ route('roles.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <div class="form-group">
                        <label for="name">Nama Role</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                        @error('name')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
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

                        {{-- Tampilkan semua permission langsung tanpa accordion --}}
                        @foreach($groupedPermissions as $groupName => $groupPermissions)
                        <div class="card card-outline card-danger mb-3">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-folder"></i> {{ $groupName }}
                                    <span class="badge badge-info ml-2">{{ count($groupPermissions) }} permission</span>
                                </h3>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-xs btn-success select-all-{{ $loop->index }}">Select All</button>
                                    <button type="button" class="btn btn-xs btn-secondary unselect-all-{{ $loop->index }}">Unselect All</button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    @foreach($groupPermissions as $permission)
                                    <div class="col-md-3">
                                        <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success mb-2">
                                            <input type="checkbox" class="custom-control-input" id="perm_{{ $permission->id }}" name="permissions[]" value="{{ $permission->name }}">
                                            <label class="custom-control-label" for="perm_{{ $permission->id }}">{{ $permission->name }}</label>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-danger">Simpan</button>
                    <a href="{{ route('roles.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        // Select All untuk setiap group
        $('button[id^="select-all-"]').on('click', function() {
            var groupIndex = $(this).attr('id').replace('select-all-', '');
            var cardBody = $(this).closest('.card').find('.card-body');
            cardBody.find('input[type="checkbox"]').prop('checked', true);
        });

        // Unselect All untuk setiap group
        $('button[id^="unselect-all-"]').on('click', function() {
            var groupIndex = $(this).attr('id').replace('unselect-all-', '');
            var cardBody = $(this).closest('.card').find('.card-body');
            cardBody.find('input[type="checkbox"]').prop('checked', false);
        });
    });
</script>
@endpush
@endsection