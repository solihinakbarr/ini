{{-- resources/views/materials/show.blade.php --}}

@extends('layouts.app')

@section('title', 'Lihat Material - ' . $material->title)

@section('header', 'Lihat Material')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fas fa-home"></i></a></li>
<li class="breadcrumb-item"><a href="{{ route('courses.index') }}">Courses</a></li>
<li class="breadcrumb-item"><a href="{{ route('courses.show', $material->training->program->course_id) }}">{{ $material->training->program->course->name }}</a></li>
<li class="breadcrumb-item"><a href="{{ route('courses.programs.show', [
    $material->training->program->course_id,
    $material->training->program_id
]) }}">{{ $material->training->program->name }}</a></li>
<li class="breadcrumb-item"><a href="{{ route('courses.programs.trainings.show', [
    $material->training->program->course_id,
    $material->training->program_id,
    $material->training_id
]) }}">{{ $material->training->name }}</a></li>
<li class="breadcrumb-item active">{{ $material->title }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-danger card-outline">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title">
                    <i class="{{ $material->icon }} mr-2"></i>
                    {{ $material->title }}
                </h3>
                <div class="card-tools ml-auto">
                    <a href="{{ route('courses.programs.trainings.show', [
    $material->training->program->course_id,
    $material->training->program_id,
    $material->training_id
]) }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Kembali ke Training
                    </a>
                </div>
            </div>

            <div class="card-body">
                <div class="row">
                    {{-- LEFT CONTENT --}}
                    <div class="col-md-8">
                        {{-- VIDEO --}}
                        @if($material->type == 'video')
                        @if($material->video_platform == 'youtube' && $material->video_id)
                        <div class="embed-responsive embed-responsive-16by9">
                            <iframe class="embed-responsive-item" src="https://www.youtube.com/embed/{{ $material->video_id }}" allowfullscreen></iframe>
                        </div>
                        @elseif($material->video_platform == 'vimeo' && $material->video_id)
                        <div class="embed-responsive embed-responsive-16by9">
                            <iframe class="embed-responsive-item" src="https://player.vimeo.com/video/{{ $material->video_id }}" allowfullscreen></iframe>
                        </div>
                        @elseif($material->file_path)
                        <video controls class="w-100">
                            <source src="{{ asset('storage/' . $material->file_path) }}" type="video/mp4">
                            Browser Anda tidak mendukung video tag.
                        </video>
                        @endif
                        @endif

                        {{-- IMAGE --}}
                        @if($material->type == 'image' && $material->file_path)
                        <div class="text-center">
                            <img src="{{ asset('storage/' . $material->file_path) }}" class="img-fluid" alt="{{ $material->title }}">
                        </div>
                        @endif

                        {{-- AUDIO --}}
                        @if($material->type == 'audio' && $material->file_path)
                        <audio controls class="w-100">
                            <source src="{{ asset('storage/' . $material->file_path) }}" type="audio/mpeg">
                            Browser Anda tidak mendukung audio tag.
                        </audio>
                        @endif

                        {{-- PDF / DOCUMENT --}}
                        @if(in_array($material->type, ['document', 'presentation']) && $material->file_path)
                        <iframe src="{{ asset('storage/' . $material->file_path) }}" width="100%" height="600" frameborder="0"></iframe>
                        <div class="mt-3 text-center">
                            <a href="{{ asset('storage/' . $material->file_path) }}" target="_blank" class="btn btn-danger">
                                <i class="fas fa-download"></i> Download File
                            </a>
                        </div>
                        @endif

                        {{-- LINK --}}
                        @if($material->type == 'link' && $material->url)
                        <div class="alert alert-info text-center">
                            <i class="fas fa-link fa-2x mb-2"></i>
                            <h5>Link Material</h5>
                            <a href="{{ $material->url }}" target="_blank" class="btn btn-danger">
                                <i class="fas fa-external-link-alt"></i> Buka Link
                            </a>
                        </div>
                        @endif

                        {{-- QUIZ --}}
                        @if($material->type == 'quiz')
                        <div class="alert alert-warning text-center">
                            <i class="fas fa-question-circle fa-2x mb-2"></i>
                            <h5>Quiz Material</h5>
                            <p>Modul quiz akan segera hadir</p>
                        </div>
                        @endif
                    </div>

                    {{-- RIGHT INFO --}}
                    <div class="col-md-4">
                        <div class="card card-danger card-outline">
                            <div class="card-header">
                                <h5 class="card-title"><i class="fas fa-info-circle"></i> Informasi Material</h5>
                            </div>
                            <div class="card-body">
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <th width="40%">Kode</th>
                                        <td>{{ $material->code }}</td>
                                    </tr>
                                    <tr>
                                        <th>Tipe</th>
                                        <td>
                                            <span class="badge badge-{{ $material->badge_color }}">
                                                <i class="{{ $material->icon }}"></i> {{ ucfirst($material->type) }}
                                            </span>
                                        </td>
                                    </tr>
                                    @if($material->duration)
                                    <tr>
                                        <th>Durasi</th>
                                        <td>{{ $material->duration }} menit</td>
                                    </tr>
                                    @endif
                                    <tr>
                                        <th>Urutan</th>
                                        <td>{{ $material->order }}</td>
                                    </tr>
                                    <tr>
                                        <th>Status</th>
                                        <td>
                                            @if($material->status == 'active')
                                            <span class="badge badge-success">Active</span>
                                            @elseif($material->status == 'inactive')
                                            <span class="badge badge-warning">Inactive</span>
                                            @else
                                            <span class="badge badge-secondary">Draft</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Wajib</th>
                                        <td>
                                            @if($material->is_required)
                                            <span class="badge badge-danger">Ya</span>
                                            @else
                                            <span class="badge badge-secondary">Tidak</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Gratis</th>
                                        <td>
                                            @if($material->is_free)
                                            <span class="badge badge-success">Ya</span>
                                            @else
                                            <span class="badge badge-secondary">Tidak</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @if($material->file_name)
                                    <tr>
                                        <th>Nama File</th>
                                        <td>{{ $material->file_name }}</td>
                                    </tr>
                                    @endif
                                    @if($material->file_size)
                                    <tr>
                                        <th>Ukuran File</th>
                                        <td>{{ $material->file_size }}</td>
                                    </tr>
                                    @endif
                                </table>
                            </div>
                        </div>

                        @if($material->description)
                        <div class="card card-danger card-outline">
                            <div class="card-header">
                                <h5 class="card-title"><i class="fas fa-align-left"></i> Deskripsi</h5>
                            </div>
                            <div class="card-body">
                                <p>{{ $material->description }}</p>
                            </div>
                        </div>
                        @endif

                        <div class="text-center">
                            @can('edit materials')
                            <a href="{{ route('materials.edit', $material->id) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Edit Material
                            </a>
                            @endcan

                            @can('delete materials')
                            <form action="{{ route('materials.destroy', $material->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus material ini?')">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                            @endcan
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection