{{-- resources/views/trainings/show.blade.php --}}

@extends('layouts.app')

@section('title', 'Detail Training')

@section('header', 'Detail Training')

@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i></a>
</li>
<li class="breadcrumb-item">
    <a href="{{ route('courses.index') }}">Courses</a>
</li>
<li class="breadcrumb-item">
    <a href="{{ route('courses.show', $training->program->course_id) }}">
        {{ $training->program->course->code }}
    </a>
</li>
<li class="breadcrumb-item">
    <a href="{{ route('courses.programs.show', [
        $training->program->course_id,
        $training->program_id
    ]) }}">
        {{ $training->program->name }}
    </a>
</li>
<li class="breadcrumb-item active">Detail Training</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-danger card-outline">

            <div class="card-header d-flex align-items-center">
                <h3 class="card-title">Informasi Training</h3>

                <div class="card-tools ml-auto">
                    @can('Training Edit')
                    <a href="{{ route('courses.programs.trainings.edit', [
                        $training->program->course_id,
                        $training->program_id,
                        $training->id
                    ]) }}" class="btn btn-warning btn-sm">
                        Edit Training
                    </a>
                    @endcan

                    <a href="{{ route('courses.programs.show', [
                        $training->program->course_id,
                        $training->program_id
                    ]) }}" class="btn btn-secondary btn-sm">
                        Kembali ke Program
                    </a>
                </div>
            </div>

            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th width="35%">Program</th>
                        <td>
                            {{ $training->program->course->name }} -
                            {{ $training->program->name }}
                        </td>
                    </tr>

                    <tr>
                        <th>Kode Training</th>
                        <td>{{ $training->code }}</td>
                    </tr>

                    <tr>
                        <th>Nama Training</th>
                        <td>{{ $training->name }}</td>
                    </tr>

                    <tr>
                        <th>Durasi</th>
                        <td>{{ $training->duration }} Jam</td>
                    </tr>

                    <tr>
                        <th>Trainer</th>
                        <td>{{ $training->trainer->employee->name ?? $training->trainer->name ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Status</th>
                        <td>
                            @if($training->status == 'active')
                            <span class="badge badge-success">Active</span>
                            @elseif($training->status == 'inactive')
                            <span class="badge badge-warning">Inactive</span>
                            @elseif($training->status == 'completed')
                            <span class="badge badge-info">Completed</span>
                            @else
                            <span class="badge badge-danger">Cancelled</span>
                            @endif
                        </td>
                    </tr>

                    <tr>
                        <th>Deskripsi</th>
                        <td>{{ $training->description ?? '-' }}</td>
                    </tr>
                </table>
            </div>

        </div>
    </div>
</div>

{{-- MATERIAL SECTION --}}
<div class="row">
    <div class="col-md-12">
        <div class="card card-danger card-outline">

            <div class="card-header d-flex align-items-center">
                <h3 class="card-title">Daftar Materials</h3>

                <div class="card-tools ml-auto">
                    @can('Material Create')
                    <a href="{{ route('courses.programs.trainings.materials.create', [
                        $training->program->course_id,
                        $training->program_id,
                        $training->id
                    ]) }}" class="btn btn-danger btn-sm">
                        <i class="fas fa-plus"></i> Tambah Material
                    </a>
                    @endcan
                </div>
            </div>

            <div class="card-body">

                @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if($training->materials && $training->materials->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Kode</th>
                                <th>Judul</th>
                                <th>Tipe</th>
                                <th>Durasi</th>
                                <th>Status</th>
                                <th>Urutan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($training->materials as $material)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $material->code }}</td>
                                <td>{{ $material->title }}</td>
                                <td>
                                    <span class="badge badge-{{ $material->badge_color ?? 'secondary' }}">
                                        {{ ucfirst($material->type ?? 'Material') }}
                                    </span>
                                </td>
                                <td>{{ $material->duration ?? '-' }} menit</td>

                                <td>
                                    @if($material->status == 'active')
                                    <span class="badge badge-success">Active</span>
                                    @elseif($material->status == 'inactive')
                                    <span class="badge badge-warning">Inactive</span>
                                    @else
                                    <span class="badge badge-secondary">Draft</span>
                                    @endif
                                </td>

                                <td>{{ $material->order }}</td>

                                <td>
                                    @can('Material View')
                                    @if($material->file_path)
                                    <a href="{{ asset('storage/' . $material->file_path) }}" target="_blank" class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i> Lihat Materi
                                    </a>
                                    @endif
                                    @endcan

                                    @can('Material Edit')
                                    <a href="{{ route('courses.programs.trainings.materials.edit', [
                                        $training->program->course_id,
                                        $training->program_id,
                                        $training->id,
                                        $material->id
                                    ]) }}" class="btn btn-warning btn-sm">Edit</a>
                                    @endcan

                                    @can('Material Delete')
                                    <form action="{{ route('courses.programs.trainings.materials.destroy', [
                                        $training->program->course_id,
                                        $training->program_id,
                                        $training->id,
                                        $material->id
                                    ]) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin hapus material ini?')">
                                            Hapus
                                        </button>
                                    </form>
                                    @endcan
                                </td>

                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="alert alert-info">
                    Belum ada material untuk training ini.
                    @can('Material Create')
                    <a href="{{ route('courses.programs.trainings.materials.create', [
                        $training->program->course_id,
                        $training->program_id,
                        $training->id
                    ]) }}">Tambah material sekarang</a>
                    @endcan
                </div>
                @endif

            </div>
        </div>
    </div>
</div>
@endsection