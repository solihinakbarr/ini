@extends('layouts.app')

@section('title', 'Course Assignments')

@section('header', 'Course Assignments')

@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="{{ route('dashboard') }}">
        <i class="fas fa-home"></i>
    </a>
</li>
<li class="breadcrumb-item active">Course Assignments</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card card-danger card-outline">

            <div class="card-header d-flex align-items-center">
                <h3 class="card-title">Daftar Course Assignment</h3>

                <div class="card-tools ml-auto">
                    @can('Kelola Peserta Create')
                    <a href="{{ route('course-assignments.create') }}" class="btn btn-danger btn-sm">
                        Tambah Assignment
                    </a>
                    @endcan
                </div>
            </div>

            <div class="card-body">

                {{-- ALERT --}}
                @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nama Batch</th>
                                <th>Course</th>
                                <th>Periode</th>
                                <th>Positions</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($assignments as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $item->name }}</td>

                                <td>{{ $item->course->name ?? '-' }}</td>

                                <td>
                                    @if($item->start_date && $item->end_date)
                                    {{ \Carbon\Carbon::parse($item->start_date)->format('d M Y') }}
                                    -
                                    {{ \Carbon\Carbon::parse($item->end_date)->format('d M Y') }}
                                    @else
                                    -
                                    @endif
                                </td>

                                <td>
                                    <span class="badge badge-info">
                                        {{ $item->positions->count() }} Position
                                    </span>
                                </td>

                                <td>
                                    @if($item->status)
                                    <span class="badge badge-success">Aktif</span>
                                    @else
                                    <span class="badge badge-secondary">Nonaktif</span>
                                    @endif
                                </td>

                                <td>
                                    @can('Kelola Peserta Index')
                                    <a href="{{ route('course-assignments.show', $item->id) }}" class="btn btn-info btn-sm">
                                        Detail
                                    </a>
                                    @endcan

                                    @can('Kelola Peserta Edit')
                                    <a href="{{ route('course-assignments.edit', $item->id) }}" class="btn btn-warning btn-sm">
                                        Edit
                                    </a>
                                    @endcan

                                    @can('Kelola Peserta Delete')
                                    <form action="{{ route('course-assignments.destroy', $item->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin hapus assignment ini?')">
                                            Hapus
                                        </button>
                                    </form>
                                    @endcan
                                </td>

                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center">Data tidak tersedia</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION --}}
                <div class="mt-3">
                    {{ $assignments->links() }}
                </div>

            </div>
        </div>
    </div>
</div>
@endsection