<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('elearning_modules')) {
            Schema::create('elearning_modules', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('judul');
                $table->string('slug')->unique();
                $table->string('kategori', 80)->default('Umum');
                $table->text('ringkasan');
                $table->longText('konten');
                $table->string('gambar')->nullable();
                $table->string('file_pdf')->nullable();
                $table->string('video_path')->nullable();
                $table->unsignedSmallInteger('estimasi_menit')->default(5);
                $table->unsignedInteger('urutan')->default(0);
                $table->enum('status', ['published', 'draft'])->default('published');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('elearning_quizzes')) {
            Schema::create('elearning_quizzes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('module_id')
                    ->constrained('elearning_modules')
                    ->onDelete('cascade');
                $table->unsignedTinyInteger('urutan')->default(1);
                $table->text('pertanyaan');
                $table->string('opsi_a', 500);
                $table->string('opsi_b', 500);
                $table->string('opsi_c', 500);
                $table->string('opsi_d', 500);
                $table->enum('jawaban_benar', ['a', 'b', 'c', 'd'])->default('a');
                $table->text('pembahasan')->nullable();
                $table->enum('sumber', ['ai', 'lokal', 'manual'])->default('lokal');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('elearning_quiz_attempts')) {
            Schema::create('elearning_quiz_attempts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('module_id')
                    ->constrained('elearning_modules')
                    ->onDelete('cascade');
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('nama_peserta', 120)->nullable();
                $table->unsignedTinyInteger('skor')->default(0);
                $table->unsignedTinyInteger('jumlah_benar')->default(0);
                $table->unsignedTinyInteger('total_soal')->default(10);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('elearning_quiz_attempts');
        Schema::dropIfExists('elearning_quizzes');
        Schema::dropIfExists('elearning_modules');
    }
};
