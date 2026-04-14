@extends('layouts.app')

@section('title', 'Nilai Essay')

@section('header', 'Nilai Essay')

@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="{{ route('dashboard') }}">
        <i class="fas fa-home"></i>
    </a>
</li>
<li class="breadcrumb-item">
    <a href="{{ route('question-access.index') }}">Assign Soal</a>
</li>
<li class="breadcrumb-item active">Nilai Essay</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-danger card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-edit"></i> Penilaian Essay
                </h3>
                <div class="card-tools">
                    <span class="badge badge-info">
                        <i class="fas fa-user"></i> {{ $data->user->employee->name ?? $data->user->name }}
                    </span>
                </div>
            </div>

            <form action="{{ route('question-access.submit-grade', $data->id) }}" method="POST">
                @csrf
                <div class="card-body">
                    {{-- Informasi Ringkasan --}}
                    <div class="alert alert-info">
                        <div class="row">
                            <div class="col-md-4">
                                <i class="fas fa-book"></i> <strong>Bank Soal:</strong> {{ $data->questionBank->name ?? '-' }}
                            </div>
                            <div class="col-md-4">
                                <i class="fas fa-question-circle"></i> <strong>Total Soal:</strong> {{ $answers->count() }} Essay
                            </div>
                            <div class="col-md-4">
                                <i class="fas fa-check-circle"></i> <strong>Sudah Dinilai:</strong>
                                {{ $answers->whereNotNull('essay_score')->count() }} dari {{ $answers->count() }}
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="bg-light">
                                <tr>
                                    <th width="5%" class="text-center">#</th>
                                    <th width="35%">Soal Essay</th>
                                    <th width="30%">Jawaban User</th>
                                    <th width="15%" class="text-center">Skor</th>
                                    <th width="15%">Feedback</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($answers as $index => $answer)
                                @php
                                $maxScore = $answer->essayQuestion->points ?? 100;
                                $isGraded = $answer->essay_score !== null;
                                @endphp
                                <tr class="{{ $isGraded ? 'table-light' : '' }}">
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>
                                        <strong>{{ $answer->essayQuestion->question ?? '-' }}</strong>
                                        <div class="mt-1">
                                            <small class="text-muted">
                                                <i class="fas fa-star"></i> Maksimal Skor: <strong>{{ $maxScore }}</strong> poin
                                            </small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="bg-light p-2 rounded" style="white-space: pre-wrap; min-height: 80px;">
                                            {{ $answer->answer ?? '-' }}
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="form-group mb-0">
                                            <input type="number"
                                                name="scores[{{ $answer->id }}]"
                                                class="form-control form-control-sm text-center @error('scores.'.$answer->id) is-invalid @enderror"
                                                value="{{ $answer->essay_score }}"
                                                min="0"
                                                max="{{ $maxScore }}"
                                                step="1"
                                                style="width: 100px; margin: 0 auto;"
                                                placeholder="-">
                                            <small class="text-muted">0 - {{ $maxScore }}</small>
                                        </div>
                                        @if($isGraded)
                                        <span class="badge badge-success mt-1">
                                            <i class="fas fa-check"></i> Sudah dinilai
                                        </span>
                                        @endif
                                    </td>
                                    <td>
                                        <textarea name="feedbacks[{{ $answer->id }}]"
                                            class="form-control form-control-sm"
                                            rows="3"
                                            placeholder="Feedback untuk user..."
                                            style="resize: vertical;">{{ $answer->essay_feedback }}</textarea>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-footer text-right">
                    <a href="{{ route('question-access.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-save"></i> Simpan Penilaian
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Validasi skor tidak melebihi maksimal
        $('input[name^="scores"]').on('change', function() {
            let max = parseInt($(this).attr('max'));
            let value = parseInt($(this).val());

            if (!isNaN(value)) {
                if (value > max) {
                    $(this).val(max);
                    alert('Skor tidak boleh melebihi ' + max);
                }
                if (value < 0) {
                    $(this).val(0);
                }
            }
        });

        // Highlight row yang sudah dinilai
        $('input[name^="scores"]').each(function() {
            let value = $(this).val();
            if (value !== null && value !== '') {
                $(this).closest('tr').addClass('table-success');
            }
        });
    });
</script>
@endpush