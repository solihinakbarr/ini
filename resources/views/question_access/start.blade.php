@extends('layouts.app')

@section('title', 'Kerjakan Soal')

@section('header', 'Kerjakan Soal')

@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="{{ route('dashboard') }}">
        <i class="fas fa-home"></i>
    </a>
</li>
<li class="breadcrumb-item active">Ujian</li>
@endsection

@section('content')

<form id="exam-form" action="{{ route('question-access.submit', $data->id) }}" method="POST">
    @csrf

    <div class="card card-danger card-outline">

        <div class="card-header">
            <h3 class="card-title">{{ $data->questionBank->name }}</h3>
        </div>

        <div class="card-body">

            <div id="question-container">

                @foreach($questions as $index => $q)
                <div class="question-item mb-4" @if($index !=0) style="display:none" @endif>

                    <p><strong>{{ $index + 1 }}. {{ $q->question }}</strong></p>

                    @if($data->questionBank->category == 'multiple_choice')

                    @foreach(['a','b','c','d','e'] as $opt)
                    @if($q->{'option_'.$opt})
                    <div>
                        <label>
                            <input type="radio"
                                name="answers[{{ $q->id }}]"
                                value="{{ $opt }}">
                            {{ strtoupper($opt) }}. {{ $q->{'option_'.$opt} }}
                        </label>
                    </div>
                    @endif
                    @endforeach

                    @else
                    <textarea name="answers[{{ $q->id }}]" class="form-control"></textarea>
                    @endif

                </div>
                @endforeach

            </div>

        </div>

        <div class="card-footer">
            <button id="submit-btn" type="submit" class="btn btn-success" style="display:none;">
                Submit Jawaban
            </button>
        </div>

    </div>
</form>
@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        let current = 0;
        let questions = document.querySelectorAll('.question-item');
        let total = questions.length;
        let form = document.getElementById('exam-form');
        let submitBtn = document.getElementById('submit-btn');
        let timer; // Deklarasi variabel timer

        function showQuestion(index) {
            // Sembunyikan semua soal
            questions.forEach(q => q.style.display = 'none');

            // Tampilkan soal aktif
            if (questions[index]) {
                questions[index].style.display = 'block';
            }

            // Tampilkan tombol submit hanya di soal terakhir
            if (index === total - 1) {
                submitBtn.style.display = 'inline-block';
            } else {
                submitBtn.style.display = 'none';
            }
        }

        function nextQuestion() {
            if (current < total - 1) {
                current++;
                showQuestion(current);
                startTimer(); // Jalankan ulang timer untuk soal berikutnya
            } else {
                clearTimeout(timer);
                alert("Waktu habis! Form akan disubmit otomatis.");
                form.submit();
            }
        }

        function startTimer() {
            clearTimeout(timer); // Reset timer sebelumnya agar tidak double
            console.log("Timer dimulai untuk soal index: " + current); // Untuk debug

            timer = setTimeout(() => {
                nextQuestion();
            }, 5000); // 5 Detik
        }

        // Ambil data kategori dari Blade
        const category = "{{ $data->questionBank->category }}";

        if (category === 'multiple_choice') {
            showQuestion(current);
            startTimer();
        } else {
            // Jika ESSAY, tampilkan semua soal sekaligus
            questions.forEach(q => q.style.display = 'block');
            submitBtn.style.display = 'inline-block';
        }
    });
</script>
@endpush
@endsection