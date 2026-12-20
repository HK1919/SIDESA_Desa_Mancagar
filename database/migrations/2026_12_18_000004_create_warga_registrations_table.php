<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('warga_registrations')) {
            Schema::create('warga_registrations', function (Blueprint $table) {
                $table->id();
                $table->string('nik', 20)->index();
                $table->string('no_kk', 20);
                $table->string('nama_lengkap', 150);
                $table->string('jenis_kelamin', 20)->default('LK');
                $table->string('hubungan', 60)->default('Kpl. Keluarga');
                $table->string('tempat_lahir', 100);
                $table->date('tanggal_lahir');
                $table->string('status_kawin', 50)->default('Belum Kawin');
                $table->string('pendidikan', 80)->nullable();
                $table->string('pekerjaan', 100)->nullable();
                $table->string('dusun', 80);
                $table->string('rt', 10);
                $table->string('rw', 10);
                $table->string('no_hp', 30);
                $table->string('foto_ktp')->nullable();
                $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->index();
                $table->text('catatan_admin')->nullable();
                $table->unsignedBigInteger('reviewed_by')->nullable();
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('warga_registrations');
    }
};
