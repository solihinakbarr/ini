@extends('layouts.app')

@section('title', 'Edit Soal')

@section('header', 'Edit Soal')

@section('content')

<div class="card">
    <div class="card-header d-flex align-items-center">
        <h3 class="card-title">Edit Soal ({{ $questionBank->category }})</h3>

        <div class="ml-auto">
            <button type="button" class="btn btn-primary btn-sm" onclick="addForm()">
                + Tambah Soal
            </button>
        </div>
    </div>

    <form method="POST" action="{{ route('questions.update', $questionBank->id) }}">
        @csrf
        @method('PUT')

        <div class="card-body" id="form-container">

            @foreach($questions as $i => $q)
            <div class="question-item border rounded p-3 mb-3 bg-light">

                {{-- ID (PENTING) --}}
                <input type="hidden" name="questions[{{ $i }}][id]" value="{{ $q->id }}">

                {{-- HEADER --}}
                <div class="d-flex mb-2">
                    <strong>Soal #{{ $loop->iteration }}</strong>
                    <button type="button" class="btn btn-danger btn-xs ml-auto" onclick="removeForm(this)">
                        Hapus
                    </button>
                </div>

                {{-- PERTANYAAN --}}
                <div class="form-group">
                    <textarea name="questions[{{ $i }}][question]" class="form-control" rows="2" required>{{ $q->question }}</textarea>
                </div>

                @if($questionBank->category == 'multiple_choice')

                <div class="row">

                    @foreach(['a','b','c','d','e'] as $opt)
                    <div class="col-md-6">
                        <div class="input-group mb-2">
                            <div class="input-group-prepend">
                                <span class="input-group-text font-weight-bold">{{ strtoupper($opt) }}</span>
                            </div>
                            <input type="text"
                                name="questions[{{ $i }}][option_{{ $opt }}]"
                                value="{{ $q->{'option_'.$opt} }}"
                                class="form-control">
                        </div>
                    </div>
                    @endforeach

                    <div class="col-md-6">
                        <select name="questions[{{ $i }}][correct_answer]" class="form-control" required>
                            <option value="">Jawaban Benar</option>
                            @foreach(['a','b','c','d','e'] as $opt)
                            <option value="{{ $opt }}" {{ $q->correct_answer == $opt ? 'selected' : '' }}>
                                {{ strtoupper($opt) }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                @else

                <div class="form-group">
                    <textarea name="questions[{{ $i }}][answer_key]" class="form-control" rows="2">{{ $q->answer_key }}</textarea>
                </div>

                @endif

            </div>
            @endforeach

        </div>

        <div class="card-footer">
            <button class="btn btn-success">Simpan Semua</button>
        </div>
    </form>
</div>

<script>
    let index = {
        {
            count($questions)
        }
    };

    function addForm() {
        let container = document.getElementById('form-container');
        let template = document.querySelector('.question-item').cloneNode(true);

        template.querySelectorAll('input, textarea, select').forEach(el => {

            if (el.name) {
                el.name = el.name.replace(/\d+/, index);
            }

            if (el.type !== 'hidden') {
                el.value = '';
            }
        });

        // HAPUS ID (biar jadi insert baru)
        let hiddenId = template.querySelector('input[type="hidden"]');
        if (hiddenId) hiddenId.remove();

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