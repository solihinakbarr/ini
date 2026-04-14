@extends('layouts.app')

@section('title', 'Detail Soal')

@section('header', 'Detail Soal')

@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="{{ route('dashboard') }}">
        <i class="fas fa-home"></i>
    </a>
</li>
<li class="breadcrumb-item">
    <a href="{{ route('question-access.index') }}">Assign Soal</a>
</li>
<li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">

        <div class="card card-danger card-outline">

            <div class="card-header">
                <h3 class="card-title">Informasi Soal User</h3>
            </div>

            <div class="card-body">

                <table class="table table-bordered">

                    <tr>
                        <th width="30%">Nama User</th>
                        <td>{{ $data->user->employee->name ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Position</th>
                        <td>{{ $data->user->employee->position->name ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Material</th>
                        <td>{{ $data->courseAssignmentUser->material->title ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Bank Soal</th>
                        <td>{{ $data->questionBank->name ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Status</th>
                        <td>
                            @if($data->status == 'not_started')
                            <span class="badge badge-secondary">Belum Mulai</span>
                            @elseif($data->status == 'in_progress')
                            <span class="badge badge-warning">Sedang Berjalan</span>
                            @elseif($data->status == 'completed')
                            <span class="badge badge-success">Selesai</span>
                            @endif
                        </td>
                    </tr>

                    @if($data->status == 'completed')
                    <tr>
                        <th>Skor</th>
                        <td>
                            @if($data->score)
                            <strong>{{ number_format($data->score, 2) }}%</strong>
                            @if($data->is_passed)
                            <span class="badge badge-success">Lulus</span>
                            @else
                            <span class="badge badge-danger">Tidak Lulus</span>
                            @endif
                            @else
                            -
                            @endif
                        </td>
                    </tr>
                    @endif

                    <tr>
                        <th>Waktu Mulai</th>
                        <td>{{ $data->started_at ? \Carbon\Carbon::parse($data->started_at)->format('d/m/Y H:i:s') : '-' }}</td>
                    </tr>

                    <tr>
                        <th>Waktu Selesai</th>
                        <td>{{ $data->finished_at ? \Carbon\Carbon::parse($data->finished_at)->format('d/m/Y H:i:s') : '-' }}</td>
                    </tr>

                    <tr>
                        <th>Tanggal Assign</th>
                        <td>{{ $data->created_at ? \Carbon\Carbon::parse($data->created_at)->format('d/m/Y H:i:s') : '-' }}</td>
                    </tr>

                </table>

            </div>

            <div class="card-footer">
                <a href="{{ route('question-access.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

                @if($data->status != 'completed' && $data->user_id == auth()->id())
                <a href="{{ route('question-access.start', $data->id) }}" class="btn btn-danger">
                    Mulai Ujian
                </a>
                @endif
            </div>

        </div>

    </div>
</div>
@endsection