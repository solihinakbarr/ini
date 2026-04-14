{{-- resources/views/users/edit.blade.php --}}

@extends('layouts.app')

@section('title', 'Edit User')

@section('header', 'Edit User')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fas fa-home"></i></a></li>
<li class="breadcrumb-item"><a href="{{ route('users.index') }}">Users</a></li>
<li class="breadcrumb-item active">Edit User</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card card-danger card-outline">
            <div class="card-header">
                <h3 class="card-title">Form Edit User</h3>
            </div>
            <form action="{{ route('users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')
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
                        <label for="employee_id">Pilih Karyawan</label>
                        <select class="form-control @error('employee_id') is-invalid @enderror" id="employee_id" name="employee_id" required>
                            <option value="">Pilih Karyawan</option>
                            @foreach($employees as $employee)
                            <option value="{{ $employee->id }}" {{ old('employee_id', $user->employee_id) == $employee->id ? 'selected' : '' }}>
                                {{ $employee->employee_code }} - {{ $employee->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('employee_id')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Roles</label>
                        <div class="row">
                            @foreach($roles as $role)
                            <div class="col-md-6">
                                <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success mb-2">
                                    <input type="checkbox" class="custom-control-input" id="role_{{ $loop->index }}" name="roles[]" value="{{ $role->name }}"
                                        {{ in_array($role->name, $userRoles) ? 'checked' : '' }}
                                        @if(in_array($user->username, ['admin', 'superadmin']) && $role->name == 'Superadmin') disabled @endif>
                                    <label class="custom-control-label" for="role_{{ $loop->index }}">{{ $role->name }}</label>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> Informasi:
                        <ul class="mb-0 mt-1">
                            <li>Username dan Nama akan otomatis mengikuti data karyawan yang dipilih</li>
                            <li>Kosongkan password jika tidak ingin mengubah</li>
                        </ul>
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-danger">Update</button>
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        $('#employee_id').change(function() {
            var employeeId = $(this).val();
            if (employeeId) {
                $.ajax({
                    url: '/get-employee/' + employeeId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('input[name="username"]').val(data.employee_code);
                        $('input[name="name"]').val(data.name);
                    }
                });
            }
        });
    });
</script>
@endpush
@endsection