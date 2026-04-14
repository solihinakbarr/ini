{{-- resources/views/courses/show.blade.php --}}

@extends('layouts.app')

@section('title', 'Detail Course')

@section('header', 'Detail Course')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fas fa-home"></i></a></li>
<li class="breadcrumb-item"><a href="{{ route('courses.index') }}">Courses</a></li>
<li class="breadcrumb-item active">Detail Course</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-danger card-outline">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title">Informasi Course</h3>
                <div class="card-tools ml-auto">
                    @can('Kelas Edit')
                    <a href="{{ route('courses.edit', $course->id) }}" class="btn btn-warning btn-sm">Edit Course</a>
                    @endcan
                    <a href="{{ route('courses.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th width="35%">Kode Course</th>
                        <td>{{ $course->code }}</td>
                    </tr>
                    <tr>
                        <th>Nama Course</th>
                        <td>{{ $course->name }}</td>
                    </tr>
                    <tr>
                        <th>Level</th>
                        <td>
                            @if($course->level == 'beginner')
                            <span class="badge badge-info">Beginner</span>
                            @elseif($course->level == 'intermediate')
                            <span class="badge badge-warning">Intermediate</span>
                            @elseif($course->level == 'advanced')
                            <span class="badge badge-danger">Advanced</span>
                            @else
                            <span class="badge badge-dark">Expert</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @if($course->status == 'active')
                            <span class="badge badge-success">Active</span>
                            @elseif($course->status == 'inactive')
                            <span class="badge badge-warning">Inactive</span>
                            @else
                            <span class="badge badge-secondary">Draft</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td>{{ $course->description ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card card-danger card-outline">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title">Daftar Programs</h3>
                <div class="card-tools ml-auto">
                    @can('Program Create')
                    <a href="{{ route('courses.programs.create', $course->id) }}" class="btn btn-danger btn-sm">
                        Tambah Program
                    </a>
                    @endcan
                </div>
            </div>
            <div class="card-body">
                @if(session('success'))
                <div class="alert alert-success alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    {{ session('success') }}
                </div>
                @endif

                @if($course->programs->count() > 0)
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Program</th>
                            <th>Kategori</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($course->programs as $program)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $program->name }}</td>
                            <td>{{ $program->category }}</td>
                            <td>
                                <a href="{{ route('courses.programs.show', [$course->id, $program->id]) }}" class="btn btn-info btn-sm">Detail</a>

                                @can('Program Edit')
                                <a href="{{ route('courses.programs.edit', [$course->id, $program->id]) }}" class="btn btn-warning btn-sm">Edit</a>
                                @endcan

                                @can('Program Delete')
                                <form action="{{ route('courses.programs.destroy', [$course->id, $program->id]) }}"
                                    method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin hapus program ini?')">
                                        Hapus
                                    </button>
                                </form>
                                @endcan
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Belum ada program untuk course ini.
                    <a href="{{ route('courses.programs.create', $course->id) }}" class="alert-link">Tambah program sekarang</a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection