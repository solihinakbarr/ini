{{-- resources/views/materials/show.blade.php --}}

@extends('layouts.app')

@section('title', 'Lihat Material - ' . $material->title)

@section('header', 'Lihat Material')

@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i></a>
</li>

<li class="breadcrumb-item">
    <a href="{{ route('courses.index') }}">Courses</a>
</li>

<li class="breadcrumb-item">
    <a href="{{ route('courses.show', $material->training->program->course_id) }}">
        {{ $material->training->program->course->name }}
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
                            <iframe class="embed-responsive-item"
                                src="https://www.youtube.com/embed/{{ $material->video_id }}"
                                allowfullscreen>
                            </iframe>
                        </div>

                        @elseif($material->video_platform == 'vimeo' && $material->video_id)
                        <div class="embed-responsive embed-responsive-16by9">
                            <iframe class="embed-responsive-item"
                                src="https://player.vimeo.com/video/{{ $material->video_id }}"
                                allowfullscreen>
                            </iframe>
                        </div>

                        @elseif($material->file_path)
                        <video controls class="w-100">
                            <source src="{{ asset('storage/' . $material->file_path) }}" type="video/mp4">
                        </video>
                        @endif

                        @endif


                        {{-- FILE / DOCUMENT --}}
                        @if(in_array($material->type, ['document','presentation','image','audio']) && $material->file_path)

                        @if($material->type == 'image')
                        <img src="{{ asset('storage/' . $material->file_path) }}" class="img-fluid">

                        @elseif($material->type == 'audio')
                        <audio controls class="w-100">
                            <source src="{{ asset('storage/' . $material->file_path) }}">
                        </audio>

                        @else
                        <div class="alert alert-info text-center">
                            <h5>{{ $material->file_name }}</h5>
                            <p>{{ $material->file_size }}</p>


                        </div>
                        @endif

                        @endif


                        {{-- LINK --}}
                        @if($material->type == 'link' && $material->url)
                        <div class="alert alert-info text-center">
                            <a href="{{ $material->url }}" target="_blank" class="btn btn-danger">
                                Buka Link
                            </a>
                        </div>
                        @endif


                        {{-- QUIZ --}}
                        @if($material->type == 'quiz')
                        <div class="alert alert-warning text-center">
                            Quiz belum tersedia
                        </div>
                        @endif

                    </div>


                    {{-- RIGHT INFO --}}
                    <div class="col-md-4">

                        <div class="card card-danger card-outline">
                            <div class="card-header">
                                <h5>Informasi</h5>
                            </div>

                            <div class="card-body">
                                <table class="table table-sm">

                                    <tr>
                                        <th>Kode</th>
                                        <td>{{ $material->code }}</td>
                                    </tr>

                                    <tr>
                                        <th>Tipe</th>
                                        <td>{{ ucfirst($material->type) }}</td>
                                    </tr>

                                    <tr>
                                        <th>Status</th>
                                        <td>{{ $material->status }}</td>
                                    </tr>

                                </table>
                            </div>
                        </div>


                        <div class="mt-3 text-center">

                            <a href="{{ route('courses.programs.trainings.materials.edit', [
                                $material->training->program->course_id,
                                $material->training->program_id,
                                $material->training_id,
                                $material->id
                            ]) }}" class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('courses.programs.trainings.materials.destroy', [
                                $material->training->program->course_id,
                                $material->training->program_id,
                                $material->training_id,
                                $material->id
                            ]) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin hapus?')">
                                    Hapus
                                </button>
                            </form>

                        </div>

                    </div>

                </div>
            </div>

        </div>

    </div>
</div>
@endsection