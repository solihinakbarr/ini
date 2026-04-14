{{-- resources/views/programs/show.blade.php --}}

@extends('layouts.app')

@section('title', 'Detail Program')

@section('header', 'Detail Program')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fas fa-home"></i></a></li>
<li class="breadcrumb-item"><a href="{{ route('courses.index') }}">Courses</a></li>
<li class="breadcrumb-item"><a href="{{ route('courses.show', $program->course_id) }}">{{ $program->course->name }}</a></li>
<li class="breadcrumb-item active">Detail Program</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-danger card-outline">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title">Informasi Program</h3>
                <div class="card-tools ml-auto">
                    @can('Program Edit')
                    <a href="{{ route('courses.programs.edit', [$program->course_id, $program->id]) }}" class="btn btn-warning btn-sm">Edit Program</a>
                    @endcan
                    <a href="{{ route('courses.show', $program->course_id) }}" class="btn btn-secondary btn-sm">Kembali ke Course</a>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th width="35%">Course</th>
                        <td>{{ $program->course->code }} - {{ $program->course->name }}</td>
                    </tr>
                    <tr>
                        <th>Nama Program</th>
                        <td>{{ $program->name }}</td>
                    </tr>
                    <tr>
                        <th>Kategori</th>
                        <td>{{ $program->category }}</td>
                    </tr>
                    <tr>
                        <th>Dibuat Pada</th>
                        <td>{{ $program->created_at->format('d/m/Y H:i:s') }}</td>
                    </tr>
                    <tr>
                        <th>Terakhir Diupdate</th>
                        <td>{{ $program->updated_at->format('d/m/Y H:i:s') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card card-danger card-outline">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title">Daftar Trainings</h3>
                <div class="card-tools ml-auto">
                    @can('Training Create')
                    <a href="{{ route('courses.programs.trainings.create', [$program->course_id, $program->id]) }}" class="btn btn-danger btn-sm">
                        + Tambah Training
                    </a>
                    @endcan
                </div>
            </div>
            <div class="card-body">
                @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if($program->trainings && $program->trainings->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Kode</th>
                                <th>Nama Training</th>
                                <th>Trainer</th>
                                <th>Durasi</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($program->trainings as $training)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $training->code }}</td>
                                <td>{{ $training->name }}</td>
                                <td>
                                    @if($training->trainer)
                                    <span class="badge badge-info">{{ $training->trainer->employee->name ?? $training->trainer->name }}</span>
                                    @else
                                    <span class="badge badge-secondary">-</span>
                                    @endif
                                </td>
                                <td>{{ $training->duration }} Jam</td>
                                <td>
                                    {!! $training->status_badge !!}
                                </td>

                                <td>
                                    <a href="{{ route('courses.programs.trainings.show', [$program->course_id, $program->id, $training->id]) }}" class="btn btn-info btn-sm">Detail</a>

                                    @can('Training Edit')
                                    <a href="{{ route('courses.programs.trainings.edit', [$program->course_id, $program->id, $training->id]) }}" class="btn btn-warning btn-sm">Edit</a>
                                    @endcan

                                    @can('Training Delete')
                                    <form action="{{ route('courses.programs.trainings.destroy', [$program->course_id, $program->id, $training->id]) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">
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
                    Belum ada training untuk program ini.
                    @can('Training Create')
                    <a href="{{ route('courses.programs.trainings.create', [$program->course_id, $program->id]) }}">Tambah training sekarang</a>
                    @endcan
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection