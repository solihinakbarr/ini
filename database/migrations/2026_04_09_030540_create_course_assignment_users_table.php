<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_assignment_users', function (Blueprint $table) {
            $table->id();

            $table->foreignId('course_assignment_id')->constrained()->cascadeOnDelete();

            $table->foreignId('program_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('training_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('material_id')->nullable()->constrained()->nullOnDelete();

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_assignment_users');
    }
};
