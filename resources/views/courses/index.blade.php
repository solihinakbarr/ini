{{-- resources/views/courses/index.blade.php --}}

@extends('layouts.app')

@section('title', 'Courses')

@section('header', 'Courses')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fas fa-home"></i></a></li>
<li class="breadcrumb-item active">Courses</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card card-danger card-outline">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title">Daftar Courses</h3>
                <div class="card-tools ml-auto">
                    @can('Kelas Create')
                    <a href="{{ route('courses.create') }}" class="btn btn-danger btn-sm">Tambah Course</a>
                    @endcan
                </div>
            </div>
            <div class="card-body">
                @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Kode</th>
                            <th>Nama Course</th>
                            <th>Level</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($courses as $course)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $course->code }}</td>
                            <td>{{ $course->name }}</td>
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
                            <td>
                                @if($course->status == 'active')
                                <span class="badge badge-success">Active</span>
                                @elseif($course->status == 'inactive')
                                <span class="badge badge-warning">Inactive</span>
                                @else
                                <span class="badge badge-secondary">Draft</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('courses.show', $course->id) }}" class="btn btn-info btn-sm">Detail</a>
                                @can('Kelas Edit')
                                <a href="{{ route('courses.edit', $course->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                @endcan
                                @can('Kelas Edit')
                                <form action="{{ route('courses.destroy', $course->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                                </form>
                                @endcan
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection