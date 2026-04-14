{{-- resources/views/question_banks/show.blade.php --}}

@extends('layouts.app')

@section('title', 'Detail Question Bank')

@section('header', 'Detail Question Bank')

@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="{{ route('dashboard') }}">
        <i class="fas fa-home"></i>
    </a>
</li>
<li class="breadcrumb-item">
    <a href="{{ route('question-banks.index') }}">Question Banks</a>
</li>
<li class="breadcrumb-item active">Detail Question Bank</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-danger card-outline">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title">Informasi Question Bank</h3>
                <div class="card-tools ml-auto">
                    @can('Bank Soal Edit')
                    <a href="{{ route('question-banks.edit', $questionBank->id) }}" class="btn btn-warning btn-sm">
                        Edit
                    </a>
                    @endcan
                    <a href="{{ route('question-banks.index') }}" class="btn btn-secondary btn-sm">
                        Kembali
                    </a>
                </div>
            </div>

            <div class="card-body">
                {{-- Alert --}}
                @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                <table class="table table-bordered">

                    <tr>
                        <th width="35%">Nama Question Bank</th>
                        <td>{{ $questionBank->name }}</td>
                    </tr>

                    <tr>
                        <th>Course</th>
                        <td>
                            {{ $questionBank->material->training->program->course->name ?? '-' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Program</th>
                        <td>
                            {{ $questionBank->material->training->program->name ?? '-' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Training</th>
                        <td>
                            {{ $questionBank->material->training->name ?? '-' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Material</th>
                        <td>
                            {{ $questionBank->material->title ?? '-' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Category</th>
                        <td>
                            @if($questionBank->category == 'multiple_choice')
                            <span class="badge badge-primary">Multiple Choice</span>
                            @else
                            <span class="badge badge-info">Essays</span>
                            @endif
                        </td>
                    </tr>

                    <tr>
                        <th>Status</th>
                        <td>
                            @if($questionBank->status)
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

{{-- LIST SOAL --}}
<div class="row">
    <div class="col-md-12">
        <div class="card card-danger card-outline">

            <div class="card-header d-flex align-items-center">
                <h3 class="card-title">Daftar Soal</h3>

                <div class="card-tools ml-auto">
                    @can('Kelola Soal Create')
                    <a href="{{ route('questions.create', $questionBank->id) }}" class="btn btn-danger btn-sm">
                        Tambah Soal
                    </a>
                    @endcan

                    @can('Kelola Soal Edit')
                    <a href="{{ route('questions.edit', $questionBank->id) }}" class="btn btn-warning btn-sm">
                        Edit Soal
                    </a>
                    @endcan
                </div>
            </div>

            <div class="card-body">

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th>Pertanyaan</th>

                            @if($questionBank->category == 'multiple_choice')
                            <th>Jawaban Benar</th>
                            @else
                            <th>Kunci Jawaban</th>
                            @endif

                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @php
                        $questions = $questionBank->category == 'multiple_choice'
                        ? $questionBank->multipleQuestions
                        : $questionBank->essayQuestions;
                        @endphp

                        @forelse($questions as $q)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $q->question }}

                                {{-- tampil opsi kalau MC --}}
                                @if($questionBank->category == 'multiple_choice')
                                <ul class="mb-0 mt-2">
                                    <li>A. {{ $q->option_a }}</li>
                                    <li>B. {{ $q->option_b }}</li>
                                    @if($q->option_c) <li>C. {{ $q->option_c }}</li> @endif
                                    @if($q->option_d) <li>D. {{ $q->option_d }}</li> @endif
                                    @if($q->option_e) <li>E. {{ $q->option_e }}</li> @endif
                                </ul>
                                @endif
                            </td>

                            <td>
                                @if($questionBank->category == 'multiple_choice')
                                <span class="badge badge-success text-uppercase">
                                    {{ $q->correct_answer }}
                                </span>
                                @else
                                {{ $q->answer_key ?? '-' }}
                                @endif
                            </td>

                            <td>
                                @can('Kelola Soal Delete')
                                <form action="{{ route('questions.destroy', [$questionBank->id, $q->id]) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus soal ini?')">
                                        Hapus
                                    </button>
                                </form>
                                @endcan
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center">Belum ada soal</td>
                        </tr>
                        @endforelse

                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>
@endsection