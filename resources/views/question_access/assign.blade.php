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
<li class="breadcrumb-item active">Pilih Bank Soal</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">

        <div class="card card-danger card-outline">

            <div class="card-header">
                <h3 class="card-title">Form Assign Soal</h3>
            </div>

            <form action="{{ route('question-access.store', $assignmentUser->id) }}" method="POST">
                @csrf

                <div class="card-body">

                    {{-- ERROR --}}
                    @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    {{-- INFO USER --}}
                    <div class="form-group">
                        <label>User</label>
                        <input type="text" class="form-control"
                            value="{{ $assignmentUser->user->employee->name ?? '-' }}" readonly>
                    </div>

                    {{-- POSITION --}}
                    <div class="form-group">
                        <label>Position</label>
                        <input type="text" class="form-control"
                            value="{{ $assignmentUser->user->employee->position->name ?? '-' }}" readonly>
                    </div>

                    {{-- PROGRAM --}}
                    <div class="form-group">
                        <label>Program</label>
                        <input type="text" class="form-control"
                            value="{{ $assignmentUser->program->name ?? '-' }}" readonly>
                    </div>

                    {{-- TRAINING --}}
                    <div class="form-group">
                        <label>Training</label>
                        <input type="text" class="form-control"
                            value="{{ $assignmentUser->training->name ?? '-' }}" readonly>
                    </div>

                    {{-- MATERIAL --}}
                    <div class="form-group">
                        <label>Material</label>
                        <input type="text" class="form-control"
                            value="{{ $assignmentUser->material->title ?? '-' }}" readonly>
                    </div>

                    {{-- QUESTION BANK --}}
                    <div class="form-group">
                        <label>Pilih Bank Soal</label>

                        <select name="question_bank_id"
                            class="form-control select2"
                            required
                            style="width:100%;">

                            <option value="">-- Pilih Bank Soal --</option>

                            @foreach($questionBanks as $qb)
                            <option value="{{ $qb->id }}">
                                {{ $qb->name }}
                                ({{ $qb->category == 'multiple_choice' ? 'Multiple Choice' : 'Essay' }})
                            </option>
                            @endforeach

                        </select>
                    </div>

                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-danger">
                        Simpan
                    </button>

                    <a href="{{ route('question-access.index') }}" class="btn btn-secondary">
                        Batal
                    </a>
                </div>

            </form>

        </div>

    </div>
</div>
@endsection


@push('scripts')
<script>
    $(document).ready(function() {
        $('.select2').select2();
    });
</script>
@endpush