@extends('layouts.app')

@section('title', 'Detail Course Assignment')

@section('header', 'Detail Course Assignment')

@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="{{ route('dashboard') }}">
        <i class="fas fa-home"></i>
    </a>
</li>
<li class="breadcrumb-item">
    <a href="{{ route('course-assignments.index') }}">Course Assignments</a>
</li>
<li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')

{{-- INFO --}}
<div class="row">
    <div class="col-md-12">
        <div class="card card-danger card-outline">

            <div class="card-header d-flex align-items-center">
                <h3 class="card-title">Informasi Assignment</h3>

                <div class="card-tools ml-auto">
                    @can('Course Assignment Edit')
                    <a href="{{ route('course-assignments.edit', $assignment->id) }}" class="btn btn-warning btn-sm">
                        Edit
                    </a>
                    @endcan
                    <a href="{{ route('course-assignments.index') }}" class="btn btn-secondary btn-sm">
                        Kembali
                    </a>
                </div>
            </div>

            <div class="card-body">
                <table class="table table-bordered">

                    <tr>
                        <th width="30%">Nama Batch</th>
                        <td>{{ $assignment->name }}</td>
                    </tr>

                    <tr>
                        <th>Course</th>
                        <td>{{ $assignment->course->name ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Periode</th>
                        <td>
                            @if($assignment->start_date && $assignment->end_date)
                            {{ \Carbon\Carbon::parse($assignment->start_date)->format('d M Y') }}
                            -
                            {{ \Carbon\Carbon::parse($assignment->end_date)->format('d M Y') }}
                            @else
                            -
                            @endif
                        </td>
                    </tr>

                    <tr>
                        <th>Status</th>
                        <td>
                            @if($assignment->status)
                            <span class="badge badge-success">Aktif</span>
                            @else
                            <span class="badge badge-secondary">Nonaktif</span>
                            @endif
                        </td>
                    </tr>

                </table>
            </div>

        </div>
    </div>
</div>

{{-- DAFTAR POSITION --}}
<div class="row mt-3">
    <div class="col-md-12">
        <div class="card card-danger card-outline">

            <div class="card-header">
                <h3 class="card-title">Daftar Position</h3>
            </div>

            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th width="5%">#</th>
                                <th>Nama Position</th>
                                <th>Total Users Assigned</th>
                                <th width="25%">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($assignment->positions as $pos)
                            @php
                            $totalAssigned = \App\Models\CourseAssignmentUser::where('course_assignment_id', $assignment->id)
                            ->whereHas('user.employee', function($q) use ($pos) {
                            $q->where('position_id', $pos->id);
                            })
                            ->count();
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $pos->name }}</td>
                                <td>
                                    <span class="badge badge-info">{{ $totalAssigned }}</span> user
                                </td>
                                <td>
                                    @can('Kelola Peserta Index')
                                    <a href="{{ route('course-assignments.positions.users.index', [$assignment->id, $pos->id]) }}"
                                        class="btn btn-primary btn-sm">
                                        👥 Assign Users
                                    </a>
                                    @endcan

                                    @can('Course Assignment Edit')
                                    <form action="{{ route('course-assignments.positions.destroy', [$assignment->id, $pos->id]) }}"
                                        method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus position ini?')">
                                            🗑️ Hapus
                                        </button>
                                    </form>
                                    @endcan
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center">Belum ada position</td>
                            </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

            </div>

        </div>
    </div>
</div>

@endsection