{{-- resources/views/questions/create.blade.php --}}

@extends('layouts.app')

@section('title', 'Tambah Soal')

@section('header', 'Tambah Soal')
@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="{{ route('dashboard') }}">
        <i class="fas fa-home"></i>
    </a>
</li>
<li class="breadcrumb-item">
    <a href="{{ route('question-banks.index') }}">Question Banks</a>
</li>
<li class="breadcrumb-item active">Tambah Soal</li>
@endsection
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-danger card-outline">

            <div class="card-header d-flex align-items-center">
                <h3 class="card-title">Tambah Soal ({{ $questionBank->category }})</h3>

                <div class="ml-auto">
                    <button type="button" class="btn btn-primary btn-sm" onclick="addForm()">
                        + Tambah Soal
                    </button>
                </div>
            </div>

            <form method="POST" action="{{ route('questions.store', $questionBank->id) }}">
                @csrf

                <div class="card-body" id="form-container">

                    {{-- TEMPLATE --}}
                    <div class="question-item border rounded p-3 mb-3 bg-light">

                        {{-- HEADER --}}
                        <div class="d-flex mb-2">
                            <strong>Soal</strong>
                            <button type="button" class="btn btn-danger btn-xs ml-auto" onclick="removeForm(this)">
                                Hapus
                            </button>
                        </div>

                        {{-- PERTANYAAN --}}
                        <div class="form-group">
                            <textarea name="questions[0][question]" class="form-control" rows="2" placeholder="Tulis pertanyaan..." required></textarea>
                        </div>

                        @if($questionBank->category == 'multiple_choice')

                        {{-- OPTIONS --}}
                        <div class="row">

                            @foreach(['a','b','c','d','e'] as $opt)
                            <div class="col-md-6">
                                <div class="input-group mb-2">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text font-weight-bold">{{ strtoupper($opt) }}</span>
                                    </div>
                                    <input type="text"
                                        name="questions[0][option_{{ $opt }}]"
                                        class="form-control"
                                        placeholder="Option {{ strtoupper($opt) }}"
                                        {{ in_array($opt, ['a','b']) ? 'required' : '' }}>
                                </div>
                            </div>
                            @endforeach

                            <div class="col-md-6">
                                <select name="questions[0][correct_answer]" class="form-control" required>
                                    <option value="">Jawaban Benar</option>
                                    @foreach(['a','b','c','d','e'] as $opt)
                                    <option value="{{ $opt }}">{{ strtoupper($opt) }}</option>
                                    @endforeach
                                </select>
                            </div>

                        </div>

                        @else

                        {{-- ESSAY --}}
                        <div class="form-group">
                            <textarea name="questions[0][answer_key]" class="form-control" rows="2" placeholder="Jawaban..."></textarea>
                        </div>

                        @endif

                    </div> {{-- ✅ PENUTUP QUESTION ITEM --}}

                </div> {{-- ✅ PENUTUP CARD BODY --}}

                <div class="card-footer">
                    <button class="btn btn-success">Simpan Semua</button>
                </div>

            </form>

        </div>
    </div>
</div>
<script>
    let index = 1;

    function addForm() {
        let container = document.getElementById('form-container');
        let template = document.querySelector('.question-item').cloneNode(true);

        template.querySelectorAll('input, textarea, select').forEach(el => {
            if (el.name) {
                el.name = el.name.replace(/\d+/, index);
                el.value = '';
            }
        });

        container.appendChild(template);
        index++;
    }

    function removeForm(btn) {
        let items = document.querySelectorAll('.question-item');

        if (items.length > 1) {
            btn.closest('.question-item').remove();
        } else {
            alert('Minimal 1 soal harus ada');
        }
    }
</script>
@endsection