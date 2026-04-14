{{-- resources/views/employees/create.blade.php --}}

@extends('layouts.app')

@section('title', 'Tambah Karyawan')

@section('header', 'Tambah Karyawan')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fas fa-home"></i></a></li>
<li class="breadcrumb-item"><a href="{{ route('employees.index') }}">Karyawan</a></li>
<li class="breadcrumb-item active">Tambah Karyawan</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-danger card-outline">
            <div class="card-header">
                <h3 class="card-title">Form Tambah Karyawan</h3>
            </div>
            <form action="{{ route('employees.store') }}" method="POST">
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
                        <label for="employee_code">Kode Karyawan</label>
                        <input type="text" class="form-control @error('employee_code') is-invalid @enderror" id="employee_code" name="employee_code" value="{{ old('employee_code') }}" required>
                        @error('employee_code')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="name">Nama Lengkap</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                        @error('name')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                        @error('email')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="phone">No. Telepon</label>
                        <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}">
                        @error('phone')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="division_id">Divisi</label>
                        <select class="form-control @error('division_id') is-invalid @enderror" id="division_id" name="division_id" required>
                            <option value="">Pilih Divisi</option>
                            @foreach($divisions as $division)
                            <option value="{{ $division->id }}" {{ old('division_id') == $division->id ? 'selected' : '' }}>
                                {{ $division->code }} - {{ $division->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('division_id')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="department_id">Departemen</label>
                        <select class="form-control @error('department_id') is-invalid @enderror" id="department_id" name="department_id" required>
                            <option value="">Pilih Departemen</option>
                        </select>
                        @error('department_id')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="section_id">Bagian</label>
                        <select class="form-control @error('section_id') is-invalid @enderror" id="section_id" name="section_id" required>
                            <option value="">Pilih Bagian</option>
                        </select>
                        @error('section_id')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="position_id">Posisi</label>
                        <select class="form-control @error('position_id') is-invalid @enderror" id="position_id" name="position_id" required>
                            <option value="">Pilih Posisi</option>
                            @foreach($positions as $position)
                            <option value="{{ $position->id }}" {{ old('position_id') == $position->id ? 'selected' : '' }}>
                                {{ $position->code }} - {{ $position->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('position_id')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="status">Status</label>
                        <select class="form-control @error('status') is-invalid @enderror" id="status" name="status" required>
                            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                            <option value="resigned" {{ old('status') == 'resigned' ? 'selected' : '' }}>Mengundurkan Diri</option>
                            <option value="terminated" {{ old('status') == 'terminated' ? 'selected' : '' }}>Diberhentikan</option>
                        </select>
                        @error('status')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-danger">Simpan</button>
                    <a href="{{ route('employees.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#division_id').change(function() {
            var divisionId = $(this).val();
            if (divisionId) {
                $.ajax({
                    url: '/get-departments/' + divisionId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#department_id').empty();
                        $('#department_id').append('<option value="">Pilih Departemen</option>');
                        $.each(data, function(key, value) {
                            $('#department_id').append('<option value="' + value.id + '">' + value.code + ' - ' + value.name + '</option>');
                        });
                        $('#section_id').empty();
                        $('#section_id').append('<option value="">Pilih Bagian</option>');
                    }
                });
            } else {
                $('#department_id').empty();
                $('#department_id').append('<option value="">Pilih Departemen</option>');
                $('#section_id').empty();
                $('#section_id').append('<option value="">Pilih Bagian</option>');
            }
        });

        $('#department_id').change(function() {
            var departmentId = $(this).val();
            if (departmentId) {
                $.ajax({
                    url: '/get-sections/' + departmentId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#section_id').empty();
                        $('#section_id').append('<option value="">Pilih Bagian</option>');
                        $.each(data, function(key, value) {
                            $('#section_id').append('<option value="' + value.id + '">' + value.code + ' - ' + value.name + '</option>');
                        });
                    }
                });
            } else {
                $('#section_id').empty();
                $('#section_id').append('<option value="">Pilih Bagian</option>');
            }
        });
    });
</script>
@endpush