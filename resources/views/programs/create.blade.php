{{-- resources/views/programs/create.blade.php --}}

@extends('layouts.app')

@section('title', 'Tambah Program - ' . $course->name)

@section('header', 'Tambah Program')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fas fa-home"></i></a></li>
<li class="breadcrumb-item"><a href="{{ route('courses.index') }}">Courses</a></li>
<li class="breadcrumb-item"><a href="{{ route('courses.show', $course->id) }}">{{ $course->name }}</a></li>
<li class="breadcrumb-item active">Tambah Program</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-danger card-outline">
            <div class="card-header">
                <h3 class="card-title">Form Tambah Program</h3>
            </div>
            <form action="{{ route('courses.programs.store', $course->id) }}" method="POST">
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
                        <label>Course</label>
                        <input type="text" class="form-control" value="{{ $course->code }} - {{ $course->name }}" disabled>
                    </div>

                    <div class="form-group">
                        <label for="name">Nama Program</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                        @error('name')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="category">Kategori</label>
                        <input type="text" class="form-control @error('category') is-invalid @enderror" id="category" name="category" value="{{ old('category') }}" required>
                        @error('category')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-danger">Simpan</button>
                    <a href="{{ route('courses.show', $course->id) }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection