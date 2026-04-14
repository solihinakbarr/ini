<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('question_answers', function (Blueprint $table) {
            $table->integer('essay_score')->nullable()->after('is_correct');
            $table->text('essay_feedback')->nullable()->after('essay_score');
            $table->timestamp('graded_at')->nullable()->after('essay_feedback');
            $table->foreignId('graded_by')->nullable()->after('graded_at')->constrained('users');
        });
    }

    public function down(): void
    {
        Schema::table('question_answers', function (Blueprint $table) {
            $table->dropColumn(['essay_score', 'essay_feedback', 'graded_at', 'graded_by']);
        });
    }
};
