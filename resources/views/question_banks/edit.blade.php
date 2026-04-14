{{-- resources/views/question_banks/edit.blade.php --}}

@extends('layouts.app')

@section('title', 'Edit Question Bank')

@section('header', 'Edit Question Bank')

@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="{{ route('dashboard') }}">
        <i class="fas fa-home"></i>
    </a>
</li>
<li class="breadcrumb-item">
    <a href="{{ route('question-banks.index') }}">Question Banks</a>
</li>
<li class="breadcrumb-item active">Edit Question Bank</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-danger card-outline">
            <div class="card-header">
                <h3 class="card-title">Form Edit Question Bank</h3>
            </div>

            <form action="{{ route('question-banks.update', $questionBank->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="card-body">

                    {{-- ERROR --}}
                    @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    {{-- COURSE --}}
                    <div class="form-group">
                        <label>Course</label>
                        <select id="course_id" class="form-control">
                            <option value="">-- Pilih Course --</option>
                            @foreach($courses as $course)
                            <option value="{{ $course->id }}"
                                {{ $course->id == $questionBank->material->training->program->course->id ? 'selected' : '' }}>
                                {{ $course->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- PROGRAM --}}
                    <div class="form-group">
                        <label>Program</label>
                        <select id="program_id" class="form-control"></select>
                    </div>

                    {{-- TRAINING --}}
                    <div class="form-group">
                        <label>Training</label>
                        <select id="training_id" class="form-control"></select>
                    </div>

                    {{-- MATERIAL --}}
                    <div class="form-group">
                        <label>Material</label>
                        <select name="material_id" id="material_id" class="form-control" required></select>
                    </div>

                    {{-- NAME --}}
                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="name" class="form-control"
                            value="{{ old('name', $questionBank->name) }}" required>
                    </div>

                    {{-- CATEGORY --}}
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category" class="form-control" required>
                            <option value="multiple_choice"
                                {{ old('category', $questionBank->category) == 'multiple_choice' ? 'selected' : '' }}>
                                Multiple Choice
                            </option>
                            <option value="essays"
                                {{ old('category', $questionBank->category) == 'essays' ? 'selected' : '' }}>
                                Essays
                            </option>
                        </select>
                    </div>

                    {{-- STATUS --}}
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control" required>
                            <option value="1"
                                {{ old('status', $questionBank->status) == 1 ? 'selected' : '' }}>
                                Aktif
                            </option>
                            <option value="0"
                                {{ old('status', $questionBank->status) == 0 ? 'selected' : '' }}>
                                Nonaktif
                            </option>
                        </select>
                    </div>

                </div>

                <div class="card-footer">
                    <button class="btn btn-danger">Update</button>
                    <a href="{{ route('question-banks.index') }}" class="btn btn-secondary">Batal</a>
                </div>

            </form>
        </div>
    </div>
</div>
<script>
    let selectedProgram = "{{ $questionBank->material->training->program->id }}";
    let selectedTraining = "{{ $questionBank->material->training->id }}";
    let selectedMaterial = "{{ $questionBank->material_id }}";

    document.getElementById('course_id').addEventListener('change', function() {
        let courseId = this.value;

        fetch(`/get-programs/${courseId}`)
            .then(res => res.json())
            .then(data => {
                let program = document.getElementById('program_id');
                program.innerHTML = '<option value="">-- Pilih Program --</option>';

                data.forEach(item => {
                    let selected = item.id == selectedProgram ? 'selected' : '';
                    program.innerHTML += `<option value="${item.id}" ${selected}>${item.name}</option>`;
                });

                program.dispatchEvent(new Event('change'));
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
                    let selected = item.id == selectedTraining ? 'selected' : '';
                    training.innerHTML += `<option value="${item.id}" ${selected}>${item.name}</option>`;
                });

                training.dispatchEvent(new Event('change'));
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
                    let selected = item.id == selectedMaterial ? 'selected' : '';
                    material.innerHTML += `<option value="${item.id}" ${selected}>${item.title}</option>`;
                });
            });
    });

    // AUTO TRIGGER SAAT LOAD
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('course_id').dispatchEvent(new Event('change'));
    });
</script>
@endsection