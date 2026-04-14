@extends('layouts.app')

@section('title', 'Assign Soal')

@section('header', 'Assign Soal')

@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="{{ route('dashboard') }}">
        <i class="fas fa-home"></i>
    </a>
</li>
<li class="breadcrumb-item">
    <a href="{{ route('question-access.index') }}">Assign Soal</a>
</li>
<li class="breadcrumb-item active">Create</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">

        <div class="card card-danger card-outline">

            <div class="card-header d-flex align-items-center">
                <h3 class="card-title">Daftar User Belum Assign Soal</h3>

                <div class="card-tools ml-auto">
                    <a href="{{ route('question-access.index') }}" class="btn btn-secondary btn-sm">
                        Kembali
                    </a>
                </div>
            </div>

            <div class="card-body">

                @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <table class="table table-bordered">

                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th>Nama User</th>
                            <th>Position</th>
                            <th>Program</th>
                            <th>Training</th>
                            <th>Material</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($data as $item)
                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            {{-- USER --}}
                            <td>{{ $item->user->employee->name ?? '-' }}</td>

                            {{-- POSITION --}}
                            <td>{{ $item->user->employee->position->name ?? '-' }}</td>

                            {{-- PROGRAM --}}
                            <td>{{ $item->program->name ?? '-' }}</td>

                            {{-- TRAINING --}}
                            <td>{{ $item->training->name ?? '-' }}</td>

                            {{-- MATERIAL --}}
                            <td>{{ $item->material->title ?? '-' }}</td>

                            {{-- AKSI --}}
                            <td>
                                <a href="{{ route('question-access.assign', $item->id) }}"
                                    class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus"></i> Assign
                                </a>
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                Semua user sudah di-assign soal
                            </td>
                        </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>
        </div>

    </div>
</div>
@endsection