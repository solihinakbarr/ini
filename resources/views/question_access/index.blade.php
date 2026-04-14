@extends('layouts.app')

@section('title', 'Assign Soal')

@section('header', 'Assign Soal')

@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="{{ route('dashboard') }}">
        <i class="fas fa-home"></i>
    </a>
</li>
<li class="breadcrumb-item active">Assign Soal</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">

        <div class="card card-danger card-outline">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title">Daftar Assign Soal</h3>
                @can('Ujian Create')
                <a href="{{ route('question-access.create') }}" class="btn btn-danger btn-sm ml-auto">
                    <i class="fas fa-plus"></i> Assign Soal
                </a>
                @endcan
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>User</th>
                                <th>Position</th>
                                <th>Bank Soal</th>
                                <th>Tipe</th>
                                <th>Status</th>
                                <th>Skor</th>
                                <th width="25%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->user->employee->name ?? $item->user->name }}</td>
                                <td>{{ $item->user->employee->position->name ?? '-' }}</td>
                                <td>{{ $item->questionBank->name ?? '-' }}</td>
                                <td>
                                    @if($item->questionBank->category == 'multiple_choice')
                                    <span class="badge badge-info">Pilihan Ganda</span>
                                    @elseif($item->questionBank->category == 'essays')
                                    <span class="badge badge-warning">Essay</span>
                                    @else
                                    <span class="badge badge-secondary">Mixed</span>
                                    @endif
                                </td>
                                <td>
                                    @if($item->status == 'not_started')
                                    <span class="badge badge-secondary">Belum Mulai</span>
                                    @elseif($item->status == 'in_progress')
                                    <span class="badge badge-warning">Sedang Berjalan</span>
                                    @elseif($item->status == 'completed')
                                    <span class="badge badge-success">Selesai</span>
                                    @endif
                                </td>
                                <td>
                                    @if($item->score !== null)
                                    <strong>{{ number_format($item->score, 2) }}%</strong>
                                    @if($item->is_passed)
                                    <span class="badge badge-success">Lulus</span>
                                    @else
                                    <span class="badge badge-danger">Tidak Lulus</span>
                                    @endif
                                    @else
                                    -
                                    @endif
                                </td>
                                <td>
                                    {{-- Tombol Detail --}}
                                    @can('Ujian Index')
                                    <a href="{{ route('question-access.detail', $item->id) }}" class="btn btn-info btn-sm" title="Detail">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
                                    @endcan

                                    {{-- Tombol Mulai (hanya untuk user yang bersangkutan dan belum selesai) --}}
                                    @can('Kerjakan Ujian')
                                    @if($item->user_id == auth()->id() && $item->status != 'completed')
                                    <a href="{{ route('question-access.start', $item->id) }}" class="btn btn-danger btn-sm" title="Mulai">
                                        <i class="fas fa-play"></i> Mulai
                                    </a>
                                    @endif
                                    @endcan

                                    {{-- Tombol Nilai (khusus essays yang sudah completed) --}}
                                    @can('Nilai Ujian')
                                    @if($item->questionBank->category == 'essays' && $item->status == 'completed')
                                    <a href="{{ route('question-access.grade', $item->id) }}" class="btn btn-warning btn-sm" title="Nilai">
                                        <i class="fas fa-edit"></i>
                                        @if($item->graded_essay_count > 0)
                                        Edit Nilai
                                        @else
                                        Nilai
                                        @endif
                                    </a>
                                    @endif
                                    @endcan

                                    {{-- Tombol Lihat Jawaban --}}
                                    @can('Lihat Jawaban')
                                    @if(
                                    ($item->questionBank->category == 'essays' && $item->answers()->count() > 0) ||
                                    ($item->questionBank->category == 'multiple_choice' && $item->status == 'completed')
                                    )
                                    <a href="{{ route('question-access.answers', $item->id) }}" class="btn btn-primary btn-sm" title="Lihat Jawaban">
                                        <i class="fas fa-list"></i> Jawaban
                                    </a>
                                    @endif
                                    @endcan
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center">Tidak ada数据</td>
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