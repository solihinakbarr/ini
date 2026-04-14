{{-- resources/views/question_banks/create.blade.php --}}

@extends('layouts.app')

@section('title', 'Tambah Question Bank')

@section('header', 'Tambah Question Bank')

@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="{{ route('dashboard') }}">
        <i class="fas fa-home"></i>
    </a>
</li>
<li class="breadcrumb-item">
    <a href="{{ route('question-banks.index') }}">Question Banks</a>
</li>
<li class="breadcrumb-item active">Tambah Question Bank</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-danger card-outline">
            <div class="card-header">
                <h3 class="card-title">Form Tambah Question Bank</h3>
            </div>

            <form action="{{ route('question-banks.store') }}" method="POST">
                @csrf

                <div class="card-body">

                    {{-- Error --}}
                    @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    {{-- Course --}}
                    <div class="form-group">
                        <label for="course_id">Course</label>
                        <select id="course_id" class="form-control">
                            <option value="">-- Pilih Course --</option>
                            @foreach($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Program --}}
                    <div class="form-group">
                        <label for="program_id">Program</label>
                        <select id="program_id" class="form-control" disabled>
                            <option value="">-- Pilih Program --</option>
                        </select>
                    </div>

                    {{-- Training --}}
                    <div class="form-group">
                        <label for="training_id">Training</label>
                        <select id="training_id" class="form-control" disabled>
                            <option value="">-- Pilih Training --</option>
                        </select>
                    </div>

                    {{-- Material --}}
                    <div class="form-group">
                        <label for="material_id">Material</label>
                        <select name="material_id" id="material_id" class="form-control @error('material_id') is-invalid @enderror" disabled required>
                            <option value="">-- Pilih Material --</option>
                        </select>

                        @error('material_id')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Nama --}}
                    <div class="form-group">
                        <label for="name">Nama Question Bank</label>
                        <input
                            type="text"
                            name="name"
                            id="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name') }}"
                            required>
                        @error('name')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Category --}}
                    <div class="form-group">
                        <label for="category">Category</label>
                        <select name="category" id="category" class="form-control @error('category') is-invalid @enderror" required>
                            <option value="">-- Pilih Category --</option>
                            <option value="multiple_choice" {{ old('category') == 'multiple_choice' ? 'selected' : '' }}>
                                Multiple Choice
                            </option>
                            <option value="essays" {{ old('category') == 'essays' ? 'selected' : '' }}>
                                Essays
                            </option>
                        </select>
                        @error('category')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                            <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                        @error('status')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-danger">Simpan</button>
                    <a href="{{ route('question-banks.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>

        </div>
    </div>
</div>
<script>
    document.getElementById('course_id').addEventListener('change', function() {
        let courseId = this.value;

        fetch(`/get-programs/${courseId}`)
            .then(res => res.json())
            .then(data => {
                let program = document.getElementById('program_id');
                program.innerHTML = '<option value="">-- Pilih Program --</option>';

                data.forEach(item => {
                    program.innerHTML += `<option value="${item.id}">${item.name}</option>`;
                });

                program.disabled = false;
            });
    });

    document.getElementById('program_id').addEventListener('change', function() {
        let programId = this.value;

        fetch(`/get-trainings/${programId}`)
            .then(res => res.json())
            .then(data => {
                let training = document.getElementById('training_id');
                training.innerHTML = '<option value="">-- Pilih Training --</option>';

                data.forEach(item => {
                    training.innerHTML += `<option value="${item.id}">${item.name}</option>`;
                });

                training.disabled = false;
            });
    });

    document.getElementById('training_id').addEventListener('change', function() {
        let trainingId = this.value;

        fetch(`/get-materials/${trainingId}`)
            .then(res => res.json())
            .then(data => {
                let material = document.getElementById('material_id');
                material.innerHTML = '<option value="">-- Pilih Material --</option>';

                data.forEach(item => {
                    material.innerHTML += `<option value="${item.id}">${item.title}</option>`;
                });

                material.disabled = false;
            });
    });
</script>
@endsection