<?php

// Migration: database/migrations/xxxx_xx_xx_xxxxxx_create_materials_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_id')->constrained('trainings')->onDelete('cascade');
            $table->string('code', 50)->unique();
            $table->string('title', 100);
            $table->text('description')->nullable();

            // Tipe materi
            $table->enum('type', ['video', 'document', 'presentation', 'image', 'audio', 'link', 'quiz'])->default('document');

            // Penyimpanan file
            $table->string('file_path', 255)->nullable();
            $table->string('file_name', 255)->nullable();
            $table->string('file_size', 50)->nullable(); // dalam KB/MB
            $table->string('file_extension', 10)->nullable();

            // Untuk link/url
            $table->string('url', 255)->nullable();

            // Untuk video (YouTube, Vimeo, etc)
            $table->string('video_id', 100)->nullable();
            $table->string('video_platform', 50)->nullable(); // youtube, vimeo, etc

            // Durasi materi (menit)
            $table->integer('duration')->nullable();

            // Urutan materi
            $table->integer('order')->default(0);

            // Status
            $table->enum('status', ['active', 'inactive', 'draft'])->default('active');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};
