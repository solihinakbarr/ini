@extends('layouts.app')

@section('title', 'Jawaban User')

@section('header', 'Jawaban User - ' . ($data->user->employee->name ?? $data->user->name))

@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="{{ route('dashboard') }}">
        <i class="fas fa-home"></i>
    </a>
</li>
<li class="breadcrumb-item">
    <a href="{{ route('question-access.index') }}">Assign Soal</a>
</li>
<li class="breadcrumb-item active">Jawaban User</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card card-danger card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-list"></i> Detail Jawaban
                </h3>
                <div class="card-tools">
                    <span class="badge badge-info">
                        <i class="fas fa-user"></i> {{ $data->user->employee->name ?? $data->user->name }}
                    </span>
                    <span class="badge badge-secondary ml-1">
                        <i class="fas fa-tag"></i>
                        @if($data->questionBank->category == 'multiple_choice')
                        Pilihan Ganda
                        @else
                        Essays
                        @endif
                    </span>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped mb-0">
                        <thead>
                            <tr>
                                <th width="5%" class="text-center">No</th>
                                <th width="40%">Soal</th>
                                <th width="35%">Jawaban User</th>
                                <th width="10%" class="text-center">Skor</th>
                                @if($data->questionBank->category == 'essays')
                                <th width="10%">Feedback</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data->answers as $index => $answer)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>
                                    @if($answer->multipleChoiceQuestion)
                                    {{ $answer->multipleChoiceQuestion->question }}
                                    <div class="text-muted small">(Pilihan Ganda)</div>
                                    @elseif($answer->essayQuestion)
                                    {{ $answer->essayQuestion->question }}
                                    <div class="text-muted small">(Essay)</div>
                                    @endif
                                </td>
                                <td>
                                    @if($answer->multipleChoiceQuestion)
                                    <strong>{{ $answer->answer ?? '-' }}</strong>
                                    @if($answer->is_correct)
                                    <span class="badge badge-success ml-2">Benar</span>
                                    @else
                                    <span class="badge badge-danger ml-2">Salah</span>
                                    @endif
                                    @else
                                    <div class="bg-light p-2 rounded">
                                        {{ $answer->answer ?? '-' }}
                                    </div>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($answer->multipleChoiceQuestion)
                                    @if($answer->is_correct)
                                    <span class="badge badge-success">✓ Benar</span>
                                    @else
                                    <span class="badge badge-danger">✗ Salah</span>
                                    @endif
                                    @elseif($answer->essayQuestion)
                                    @if($answer->essay_score !== null)
                                    <div>
                                        <strong class="text-success">{{ $answer->essay_score }}</strong>
                                        <span class="text-muted">/ {{ $answer->essayQuestion->points ?? 100 }}</span>
                                    </div>
                                    @else
                                    <span class="badge badge-secondary">Belum dinilai</span>
                                    @endif
                                    @endif
                                </td>
                                @if($data->questionBank->category == 'essays')
                                <td>
                                    {{ $answer->essay_feedback ?? '-' }}
                                    @if($answer->grader)
                                    <div class="small text-muted mt-1">
                                        Dinilai: {{ $answer->grader->employee->name ?? $answer->grader->name }}
                                    </div>
                                    @endif
                                </td>
                                @endif
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($data->score !== null)
                <div class="p-3 bg-light border-top">
                    <div class="row">
                        <div class="col-md-6">
                            <strong>Total Skor:</strong> {{ number_format($data->score, 2) }}%
                        </div>
                        <div class="col-md-6">
                            <strong>Status:</strong>
                            @if($data->is_passed)
                            <span class="badge badge-success">Lulus</span>
                            @else
                            <span class="badge badge-danger">Tidak Lulus</span>
                            @endif
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <div class="card-footer">
                <a href="{{ route('question-access.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>

                @if($data->questionBank->category == 'essays' && $data->status == 'completed')
                @php
                $totalEssay = $data->questionBank->essayQuestions()->count();
                $gradedEssay = $data->answers()->whereNotNull('essay_score')->count();
                @endphp
                @if($totalEssay > 0 && $gradedEssay < $totalEssay)
                    <a href="{{ route('question-access.grade', $data->id) }}" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit"></i> Nilai Essay
                    </a>
                    @endif
                    @endif
            </div>
        </div>
    </div>
</div>
@endsection