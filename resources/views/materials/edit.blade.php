{{-- resources/views/materials/edit.blade.php --}}

@extends('layouts.app')

@section('title', 'Edit Material - ' . $material->title)

@section('header', 'Edit Material')
@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i></a>
</li>

<li class="breadcrumb-item">
    <a href="{{ route('courses.index') }}">Courses</a>
</li>

<li class="breadcrumb-item">
    <a href="{{ route('courses.show', $material->training->program->course_id) }}">
        {{ $material->training->program->course->code }}
    </a>
</li>

<li class="breadcrumb-item">
    <a href="{{ route('courses.programs.show', [
        $material->training->program->course_id,
        $material->training->program_id
    ]) }}">
        {{ $material->training->program->name }}
    </a>
</li>

<li class="breadcrumb-item">
    <a href="{{ route('courses.programs.trainings.show', [
        $material->training->program->course_id,
        $material->training->program_id,
        $material->training_id
    ]) }}">
        {{ $material->training->name }}
    </a>
</li>

<li class="breadcrumb-item active">Edit Material</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-danger card-outline">
            <div class="card-header">
                <h3 class="card-title">Form Edit Material</h3>
            </div>
            <form action="{{ route('courses.programs.trainings.materials.update', [
                $material->training->program->course_id,
                $material->training->program_id,
                $material->training_id,
                $material->id
            ]) }}" method="POST" enctype="multipart/form-data">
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
                        <label>Training</label>
                        <input type="text" class="form-control" value="{{ $material->training->code }} - {{ $material->training->name }}" disabled>
                    </div>

                    <div class="form-group">
                        <label for="code">Kode Material</label>
                        <input type="text" class="form-control @error('code') is-invalid @enderror" id="code" name="code" value="{{ old('code', $material->code) }}" required>
                        @error('code')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="title">Judul Material</label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $material->title) }}" required>
                        @error('title')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="type">Tipe Material</label>
                        <select class="form-control @error('type') is-invalid @enderror" id="type" name="type" required>
                            <option value="">Pilih Tipe</option>
                            <option value="video" {{ old('type', $material->type) == 'video' ? 'selected' : '' }}>Video</option>
                            <option value="document" {{ old('type', $material->type) == 'document' ? 'selected' : '' }}>Document</option>
                            <option value="presentation" {{ old('type', $material->type) == 'presentation' ? 'selected' : '' }}>Presentation</option>
                            <option value="image" {{ old('type', $material->type) == 'image' ? 'selected' : '' }}>Image</option>
                            <option value="audio" {{ old('type', $material->type) == 'audio' ? 'selected' : '' }}>Audio</option>
                            <option value="link" {{ old('type', $material->type) == 'link' ? 'selected' : '' }}>Link</option>
                            <option value="quiz" {{ old('type', $material->type) == 'quiz' ? 'selected' : '' }}>Quiz</option>
                        </select>
                        @error('type')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div id="file_upload_section" style="display: none;">
                        <div class="form-group">
                            <label for="file">Upload File</label>
                            @if($material->file_path)
                            <div class="alert alert-info">
                                <i class="fas fa-file"></i> File saat ini: {{ $material->file_name }} ({{ $material->file_size }})
                                <button type="button" class="btn btn-sm btn-danger float-right" id="remove_file_btn">Hapus File</button>
                                <input type="hidden" name="remove_file" id="remove_file" value="0">
                            </div>
                            @endif
                            <input type="file" class="form-control-file @error('file') is-invalid @enderror" id="file" name="file">
                            <small class="text-muted">Maksimal 200MB. Kosongkan jika tidak ingin mengubah file</small>
                            @error('file')
                            <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div id="url_section" style="display: none;">
                        <div class="form-group">
                            <label for="url">URL / Link</label>
                            <input type="url" class="form-control @error('url') is-invalid @enderror" id="url" name="url" value="{{ old('url', $material->url) }}">
                            <small class="text-muted">Contoh: https://www.example.com/materi</small>
                            @error('url')
                            <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div id="video_section" style="display: none;">
                        <div class="form-group">
                            <label for="video_platform">Platform Video</label>
                            <select class="form-control @error('video_platform') is-invalid @enderror" id="video_platform" name="video_platform">
                                <option value="">Pilih Platform</option>
                                <option value="youtube" {{ old('video_platform', $material->video_platform) == 'youtube' ? 'selected' : '' }}>YouTube</option>
                                <option value="vimeo" {{ old('video_platform', $material->video_platform) == 'vimeo' ? 'selected' : '' }}>Vimeo</option>
                            </select>
                            @error('video_platform')
                            <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="video_id">Video ID</label>
                            <input type="text" class="form-control @error('video_id') is-invalid @enderror" id="video_id" name="video_id" value="{{ old('video_id', $material->video_id) }}">
                            <small class="text-muted">
                                YouTube: ambil ID dari URL (contoh: dQw4w9WgXcQ)<br>
                                Vimeo: ambil ID dari URL (contoh: 76979871)
                            </small>
                            @error('video_id')
                            <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="duration">Durasi (menit)</label>
                        <input type="number" class="form-control @error('duration') is-invalid @enderror" id="duration" name="duration" value="{{ old('duration', $material->duration) }}" min="1">
                        @error('duration')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="order">Urutan</label>
                        <input type="number" class="form-control @error('order') is-invalid @enderror" id="order" name="order" value="{{ old('order', $material->order) }}" min="0">
                        <small class="text-muted">Semakin kecil angka, semakin atas urutannya</small>
                        @error('order')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="status">Status</label>
                        <select class="form-control @error('status') is-invalid @enderror" id="status" name="status" required>
                            <option value="active" {{ old('status', $material->status) == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $material->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            <option value="draft" {{ old('status', $material->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                        </select>
                        @error('status')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="description">Deskripsi</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4">{{ old('description', $material->description) }}</textarea>
                        @error('description')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-danger">Update</button>

                    <a href="{{ route('courses.programs.trainings.show', [
                        $material->training->program->course_id,
                        $material->training->program_id,
                        $material->training_id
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
    $(document).ready(function() {
        $('#type').change(function() {
            var type = $(this).val();

            $('#file_upload_section').hide();
            $('#url_section').hide();
            $('#video_section').hide();

            if (type == 'video') {
                $('#video_section').show();
                $('#file_upload_section').show();
            } else if (type == 'link') {
                $('#url_section').show();
            } else if (type == 'document' || type == 'presentation' || type == 'image' || type == 'audio') {
                $('#file_upload_section').show();
            } else if (type == 'quiz') {
                // Quiz akan ditangani terpisah
            }
        });

        $('#type').trigger('change');

        $('#remove_file_btn').click(function() {
            if (confirm('Yakin ingin menghapus file ini?')) {
                $('#remove_file').val(1);
                $(this).closest('.alert').hide();
            }
        });
    });
</script>
@endpush
@endsection