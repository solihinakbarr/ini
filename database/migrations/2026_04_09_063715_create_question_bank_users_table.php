<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('question_bank_users', function (Blueprint $table) {
            $table->id();

            // relasi utama
            $table->foreignId('question_bank_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // dari assignment
            $table->foreignId('course_assignment_id')->nullable()->constrained()->nullOnDelete();

            // 🔥 akses ujian
            $table->boolean('is_unlocked')->default(false);

            // progress
            $table->enum('status', ['not_started', 'in_progress', 'completed'])->default('not_started');

            // waktu
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();

            // hasil
            $table->integer('score')->nullable();
            $table->boolean('is_passed')->default(false);

            $table->timestamps();

            // anti duplicate
            $table->unique(['question_bank_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('question_bank_users');
    }
};
