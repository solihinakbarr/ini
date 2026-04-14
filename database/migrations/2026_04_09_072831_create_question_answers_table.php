<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('question_answers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('question_bank_user_id')->constrained()->cascadeOnDelete();

            // relasi soal (optional salah satu)
            $table->foreignId('multiple_question_id')->nullable()->constrained('multiple_choice_questions')->cascadeOnDelete();
            $table->foreignId('essay_question_id')->nullable()->constrained()->cascadeOnDelete();

            // jawaban user
            $table->text('answer')->nullable();

            // untuk PG (benar/salah)
            $table->boolean('is_correct')->nullable();

            // nilai essay (manual)
            $table->integer('score')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('question_answers');
    }
};
