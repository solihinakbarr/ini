{{-- resources/views/sections/create.blade.php --}}

@extends('layouts.app')

@section('title', 'Tambah Bagian')

@section('header', 'Tambah Bagian')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fas fa-home"></i></a></li>
<li class="breadcrumb-item"><a href="{{ route('sections.index') }}">Bagian</a></li>
<li class="breadcrumb-item active">Tambah Bagian</li>
@endsection

@section('content')
<div class="row">
    <div class="col">
        <div class="card card-danger card-outline">
            <div class="card-header">
                <h3 class="card-title">Form Tambah Bagian</h3>
            </div>
            <form action="{{ route('sections.store') }}" method="POST">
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
                        <label for="department_id">Departemen</label>
                        <select class="form-control @error('department_id') is-invalid @enderror" id="department_id" name="department_id" required>
                            <option value="">Pilih Departemen</option>
                            @foreach($departments as $department)
                            <option value="{{ $department->id }}" {{ old('department_id') == $department->id ? 'selected' : '' }}>
                                {{ $department->code }} - {{ $department->name }} ({{ $department->division->name }})
                            </option>
                            @endforeach
                        </select>
                        @error('department_id')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="code">Kode</label>
                        <input type="text" class="form-control @error('code') is-invalid @enderror" id="code" name="code" value="{{ old('code') }}" required>
                        @error('code')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="name">Nama</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                        @error('name')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-danger">Simpan</button>
                    <a href="{{ route('sections.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection