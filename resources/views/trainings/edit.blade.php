{{-- resources/views/trainings/edit.blade.php --}}

@extends('layouts.app')

@section('title', 'Edit Training - ' . $training->name)

@section('header', 'Edit Training')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fas fa-home"></i></a></li>
<li class="breadcrumb-item"><a href="{{ route('courses.index') }}">Courses</a></li>
<li class="breadcrumb-item"><a href="{{ route('courses.show', $program->course_id) }}">{{ $program->course->name }}</a></li>
<li class="breadcrumb-item"><a href="{{ route('courses.programs.show', [$program->course_id, $program->id]) }}">{{ $program->name }}</a></li>
<li class="breadcrumb-item active">Edit Training</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-danger card-outline">
            <div class="card-header">
                <h3 class="card-title">Form Edit Training</h3>
            </div>
            <form action="{{ route('courses.programs.trainings.update', [$program->course_id, $program->id, $training->id]) }}" method="POST">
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
                        <label>Program</label>
                        <input type="text" class="form-control" value="{{ $program->course->name }} - {{ $program->name }}" disabled>
                    </div>

                    <div class="form-group">
                        <label for="code">Kode Training</label>
                        <input type="text" class="form-control @error('code') is-invalid @enderror" id="code" name="code" value="{{ old('code', $training->code) }}" required>
                        @error('code')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="name">Nama Training</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $training->name) }}" required>
                        @error('name')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="user_id">Trainer <small class="text-muted">(Opsional)</small></label>
                        <select class="form-control @error('user_id') is-invalid @enderror" id="user_id" name="user_id">
                            <option value="">-- Pilih Trainer --</option>
                            @foreach($trainers as $trainer)
                            <option value="{{ $trainer->id }}" {{ old('user_id', $training->user_id) == $trainer->id ? 'selected' : '' }}>
                                {{ $trainer->employee->employee_code ?? '' }} - {{ $trainer->name }} ({{ $trainer->employee->name }})
                            </option>
                            @endforeach
                        </select>
                        @error('user_id')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                        <small class="form-text text-muted">Pilih trainer yang akan mengajar training ini.</small>
                    </div>

                    <div class="form-group">
                        <label for="duration">Durasi (Jam)</label>
                        <input type="number" class="form-control @error('duration') is-invalid @enderror" id="duration" name="duration" value="{{ old('duration', $training->duration) }}" min="1" required>
                        @error('duration')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="status">Status</label>
                        <select class="form-control @error('status') is-invalid @enderror" id="status" name="status" required>
                            <option value="active" {{ old('status', $training->status) == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $training->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            <option value="completed" {{ old('status', $training->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ old('status', $training->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                        @error('status')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="description">Deskripsi</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4">{{ old('description', $training->description) }}</textarea>
                        @error('description')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-danger">Update</button>
                    <a href="{{ route('courses.programs.show', [$program->course_id, $program->id]) }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection