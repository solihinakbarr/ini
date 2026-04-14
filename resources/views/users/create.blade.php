{{-- resources/views/users/create.blade.php --}}

@extends('layouts.app')

@section('title', 'Tambah User')

@section('header', 'Tambah User')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fas fa-home"></i></a></li>
<li class="breadcrumb-item"><a href="{{ route('users.index') }}">Users</a></li>
<li class="breadcrumb-item active">Tambah User</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card card-danger card-outline">
            <div class="card-header">
                <h3 class="card-title">Form Tambah User</h3>
            </div>
            <form action="{{ route('users.store') }}" method="POST">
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
                        <label for="employee_id">Pilih Karyawan</label>
                        <select class="form-control @error('employee_id') is-invalid @enderror" id="employee_id" name="employee_id" required>
                            <option value="">Pilih Karyawan</option>
                            @foreach($employees as $employee)
                            <option value="{{ $employee->id }}" {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
                                {{ $employee->employee_code }} - {{ $employee->name }}
                            </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Hanya menampilkan karyawan yang belum memiliki user</small>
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
                                    <input type="checkbox" class="custom-control-input" id="role_{{ $loop->index }}" name="roles[]" value="{{ $role->name }}">
                                    <label class="custom-control-label" for="role_{{ $loop->index }}">{{ $role->name }}</label>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <small class="text-muted">Default role akan diisi Employee jika tidak dipilih</small>
                    </div>

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> Informasi:
                        <ul class="mb-0 mt-1">
                            <li>Username akan otomatis menggunakan kode karyawan</li>
                            <li>Nama akan otomatis menggunakan nama karyawan</li>
                            <li>Password default: <strong>password123</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-danger">Simpan</button>
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection