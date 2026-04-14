{{-- resources/views/materials/create.blade.php --}}

@extends('layouts.app')

@section('title', 'Tambah Material - ' . $training->name)

@section('header', 'Tambah Material')

@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i></a>
</li>

<li class="breadcrumb-item">
    <a href="{{ route('courses.index') }}">Courses</a>
</li>

<li class="breadcrumb-item">
    <a href="{{ route('courses.show', $course->id) }}">
        {{ $course->code }}
    </a>
</li>

<li class="breadcrumb-item">
    <a href="{{ route('courses.programs.show', [
        $course->id,
        $program->id
    ]) }}">
        {{ $program->name }}
    </a>
</li>

<li class="breadcrumb-item">
    <a href="{{ route('courses.programs.trainings.show', [
        $course->id,
        $program->id,
        $training->id
    ]) }}">
        {{ $training->code }}
    </a>
</li>

<li class="breadcrumb-item active">Tambah Material</li>
@endsection


@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-danger card-outline">

            <div class="card-header">
                <h3 class="card-title">Form Tambah Material</h3>
            </div>

            <form action="{{ route('courses.programs.trainings.materials.store', [
                $course->id,
                $program->id,
                $training->id
            ]) }}" method="POST" enctype="multipart/form-data">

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
                        <label>Training</label>
                        <input type="text" class="form-control"
                            value="{{ $training->code }} - {{ $training->name }}" disabled>
                    </div>


                    <div class="form-group">
                        <label>Kode Material</label>
                        <input type="text" name="code"
                            class="form-control @error('code') is-invalid @enderror"
                            value="{{ old('code') }}" required>
                        @error('code')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>


                    <div class="form-group">
                        <label>Judul Material</label>
                        <input type="text" name="title"
                            class="form-control @error('title') is-invalid @enderror"
                            value="{{ old('title') }}" required>
                        @error('title')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>


                    <div class="form-group">
                        <label>Tipe Material</label>
                        <select name="type" id="type"
                            class="form-control @error('type') is-invalid @enderror" required>
                            <option value="">Pilih Tipe</option>
                            <option value="video">Video</option>
                            <option value="document">Document</option>
                            <option value="presentation">Presentation</option>
                            <option value="image">Image</option>
                            <option value="audio">Audio</option>
                            <option value="link">Link</option>
                            <option value="quiz">Quiz</option>
                        </select>
                    </div>


                    {{-- FILE --}}
                    <div id="file_upload_section" style="display:none;">
                        <div class="form-group">
                            <label>Upload File</label>
                            <input type="file" name="file" class="form-control-file">
                        </div>
                    </div>


                    {{-- URL --}}
                    <div id="url_section" style="display:none;">
                        <div class="form-group">
                            <label>URL</label>
                            <input type="url" name="url" class="form-control">
                        </div>
                    </div>


                    {{-- VIDEO --}}
                    <div id="video_section" style="display:none;">
                        <div class="form-group">
                            <label>Platform</label>
                            <select name="video_platform" class="form-control">
                                <option value="youtube">YouTube</option>
                                <option value="vimeo">Vimeo</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Video ID</label>
                            <input type="text" name="video_id" class="form-control">
                        </div>
                    </div>


                    <div class="form-group">
                        <label>Durasi (menit)</label>
                        <input type="number" name="duration" class="form-control">
                    </div>


                    <div class="form-group">
                        <label>Urutan</label>
                        <input type="number" name="order" class="form-control" value="0">
                    </div>


                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="draft">Draft</option>
                        </select>
                    </div>


                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="description" class="form-control"></textarea>
                    </div>

                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-danger">Simpan</button>

                    <a href="{{ route('courses.programs.trainings.show', [
                        $course->id,
                        $program->id,
                        $training->id
                    ]) }}" class="btn btn-secondary">
                        Batal
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>


@push('scripts')
<script>
    $('#type').change(function() {
        let type = $(this).val();

        $('#file_upload_section').hide();
        $('#url_section').hide();
        $('#video_section').hide();

        if (type === 'video') {
            $('#video_section').show();
            $('#file_upload_section').show();
        } else if (type === 'link') {
            $('#url_section').show();
        } else if (['document', 'presentation', 'image', 'audio'].includes(type)) {
            $('#file_upload_section').show();
        }
    });
</script>
@endpush

@endsection