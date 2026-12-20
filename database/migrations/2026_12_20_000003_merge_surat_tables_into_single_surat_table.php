<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('surat')) {
            return;
        }

        // 1. Tambah kolom jenis_surat & bidang_usaha (nullable)
        Schema::table('surat', function (Blueprint $table) {
            if (! Schema::hasColumn('surat', 'jenis_surat')) {
                $table->enum('jenis_surat', ['sktm', 'sku', 'skd'])
                    ->default('sktm')
                    ->after('id');
            }

            if (! Schema::hasColumn('surat', 'bidang_usaha')) {
                $table->string('bidang_usaha', 255)
                    ->nullable()
                    ->after('ttd');
            }
        });

        // Pastikan baris lama di tabel surat memiliki jenis_surat = 'sktm'
        DB::table('surat')->update(['jenis_surat' => 'sktm']);

        $validUserIds = DB::table('users')->pluck('id')->all();

        // 2. Pindahkan data dari surat__keteranganusaha (SKU)
        if (Schema::hasTable('surat__keteranganusaha')) {
            $skuRows = DB::table('surat__keteranganusaha')->orderBy('id')->get();

            foreach ($skuRows as $row) {
                $reviewedBy = ($row->reviewed_by && in_array($row->reviewed_by, $validUserIds, true))
                    ? $row->reviewed_by
                    : null;

                DB::table('surat')->insert([
                    'jenis_surat' => 'sku',
                    'nik' => $row->nik,
                    'no_surat' => $row->no_surat,
                    'no_kk' => $row->no_kk,
                    'nama' => $row->nama,
                    'jenis_kelamin' => $row->jenis_kelamin,
                    'tempat_lahir' => $row->tempat_lahir,
                    'tanggal_lahir' => $row->tanggal_lahir,
                    'status_penduduk' => $row->status_penduduk,
                    'pekerjaan' => $row->pekerjaan,
                    'dusun' => $row->dusun,
                    'rt' => $row->rt,
                    'rw' => $row->rw,
                    'id_kades' => $row->id_kades,
                    'nama_ttd' => $row->nama_ttd,
                    'ttd' => $row->ttd,
                    'bidang_usaha' => $row->bidang_usaha,
                    'pilihsurat' => 'Surat Keterangan Usaha',
                    'permohonan' => $row->permohonan,
                    'no_hp' => $row->no_hp,
                    'status' => $row->status,
                    'catatan_admin' => $row->catatan_admin,
                    'reviewed_at' => $row->reviewed_at,
                    'reviewed_by' => $reviewedBy,
                    'is_read' => $row->is_read,
                    'user_id' => $row->user_id,
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                    'verification_token' => $row->verification_token,
                ]);
            }
        }

        // 3. Pindahkan data dari surat_domisili (SKD)
        if (Schema::hasTable('surat_domisili')) {
            $skdRows = DB::table('surat_domisili')->orderBy('id')->get();

            foreach ($skdRows as $row) {
                $reviewedBy = ($row->reviewed_by && in_array($row->reviewed_by, $validUserIds, true))
                    ? $row->reviewed_by
                    : null;

                DB::table('surat')->insert([
                    'jenis_surat' => 'skd',
                    'nik' => $row->nik,
                    'no_surat' => $row->no_surat,
                    'no_kk' => $row->no_kk,
                    'nama' => $row->nama,
                    'jenis_kelamin' => $row->jenis_kelamin,
                    'tempat_lahir' => $row->tempat_lahir,
                    'tanggal_lahir' => $row->tanggal_lahir,
                    'status_penduduk' => $row->status_penduduk,
                    'pekerjaan' => $row->pekerjaan,
                    'dusun' => $row->dusun,
                    'rt' => $row->rt,
                    'rw' => $row->rw,
                    'id_kades' => $row->id_kades,
                    'nama_ttd' => $row->nama_ttd,
                    'ttd' => $row->ttd,
                    'bidang_usaha' => null,
                    'pilihsurat' => 'Surat Keterangan Domisili',
                    'permohonan' => $row->permohonan,
                    'no_hp' => $row->no_hp,
                    'status' => $row->status,
                    'catatan_admin' => $row->catatan_admin,
                    'reviewed_at' => $row->reviewed_at,
                    'reviewed_by' => $reviewedBy,
                    'is_read' => $row->is_read,
                    'user_id' => $row->user_id,
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                    'verification_token' => $row->verification_token,
                ]);
            }
        }

        // Sanitasi reviewed_by yang mungkin tidak valid pada baris SKTM lama sebelum pasang FK
        if (! empty($validUserIds)) {
            DB::table('surat')
                ->whereNotNull('reviewed_by')
                ->whereNotIn('reviewed_by', $validUserIds)
                ->update(['reviewed_by' => null]);
        } else {
            DB::table('surat')->whereNotNull('reviewed_by')->update(['reviewed_by' => null]);
        }

        // 4. Hapus kolom redundan pilihsurat, tambah FK reviewed_by & composite indexes
        Schema::table('surat', function (Blueprint $table) {
            if (Schema::hasColumn('surat', 'pilihsurat')) {
                $table->dropColumn('pilihsurat');
            }

            $table->foreign('reviewed_by', 'surat_reviewed_by_foreign')
                ->references('id')
                ->on('users')
                ->nullOnDelete();

            $table->index(['jenis_surat', 'status', 'created_at'], 'surat_jenis_status_created_index');
            $table->index(['jenis_surat', 'is_read'], 'surat_jenis_read_index');
            $table->index(['user_id', 'created_at'], 'surat_user_created_index');
        });

        // 5. Hapus 2 tabel lama setelah data berhasil dipindahkan
        Schema::dropIfExists('surat__keteranganusaha');
        Schema::dropIfExists('surat_domisili');
    }

    public function down(): void
    {
        if (! Schema::hasTable('surat__keteranganusaha')) {
            Schema::create('surat__keteranganusaha', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('nik');
                $table->string('no_surat')->nullable();
                $table->string('no_kk');
                $table->string('nama');
                $table->string('jenis_kelamin');
                $table->string('tempat_lahir');
                $table->date('tanggal_lahir');
                $table->string('status_penduduk');
                $table->string('pekerjaan');
                $table->string('dusun');
                $table->string('rt');
                $table->string('rw');
                $table->unsignedBigInteger('id_kades');
                $table->string('nama_ttd');
                $table->string('ttd');
                $table->string('bidang_usaha');
                $table->enum('pilihsurat', ['Surat Keterangan Tidak Mampu', 'Surat Keterangan Usaha', 'Surat Keterangan Domisili']);
                $table->string('permohonan');
                $table->string('no_hp');
                $table->enum('status', ['Pending', 'Approve', 'Cancel'])->default('Pending');
                $table->text('catatan_admin')->nullable();
                $table->timestamp('reviewed_at')->nullable();
                $table->unsignedBigInteger('reviewed_by')->nullable();
                $table->boolean('is_read')->default(false);
                $table->unsignedBigInteger('user_id')->nullable();
                $table->timestamps();
                $table->string('verification_token', 64)->nullable()->unique();

                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
                $table->foreign('nik')->references('nik')->on('penduduk')->onDelete('cascade');
                $table->foreign('id_kades')->references('id')->on('kepala_desa')->onDelete('cascade');
            });
        }

        if (! Schema::hasTable('surat_domisili')) {
            Schema::create('surat_domisili', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('nik');
                $table->string('no_surat')->nullable();
                $table->string('no_kk');
                $table->string('nama');
                $table->string('jenis_kelamin');
                $table->string('tempat_lahir');
                $table->date('tanggal_lahir');
                $table->string('status_penduduk');
                $table->string('pekerjaan');
                $table->string('dusun');
                $table->string('rt');
                $table->string('rw');
                $table->unsignedBigInteger('id_kades');
                $table->string('nama_ttd');
                $table->string('ttd');
                $table->enum('pilihsurat', ['Surat Keterangan Tidak Mampu', 'Surat Keterangan Usaha', 'Surat Keterangan Domisili']);
                $table->string('permohonan');
                $table->string('no_hp');
                $table->enum('status', ['Pending', 'Approve', 'Cancel'])->default('Pending');
                $table->text('catatan_admin')->nullable();
                $table->timestamp('reviewed_at')->nullable();
                $table->unsignedBigInteger('reviewed_by')->nullable();
                $table->boolean('is_read')->default(false);
                $table->unsignedBigInteger('user_id')->nullable();
                $table->timestamps();
                $table->string('verification_token', 64)->nullable()->unique();

                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
                $table->foreign('nik')->references('nik')->on('penduduk')->onDelete('cascade');
                $table->foreign('id_kades')->references('id')->on('kepala_desa')->onDelete('cascade');
            });
        }

        if (Schema::hasTable('surat') && Schema::hasColumn('surat', 'jenis_surat')) {
            Schema::table('surat', function (Blueprint $table) {
                if (! Schema::hasColumn('surat', 'pilihsurat')) {
                    $table->enum('pilihsurat', ['Surat Keterangan Tidak Mampu', 'Surat Keterangan Usaha', 'Surat Keterangan Domisili'])
                        ->default('Surat Keterangan Tidak Mampu')
                        ->after('ttd');
                }
            });

            $skuRows = DB::table('surat')->where('jenis_surat', 'sku')->orderBy('id')->get();
            foreach ($skuRows as $row) {
                DB::table('surat__keteranganusaha')->insert([
                    'nik' => $row->nik,
                    'no_surat' => $row->no_surat,
                    'no_kk' => $row->no_kk,
                    'nama' => $row->nama,
                    'jenis_kelamin' => $row->jenis_kelamin,
                    'tempat_lahir' => $row->tempat_lahir,
                    'tanggal_lahir' => $row->tanggal_lahir,
                    'status_penduduk' => $row->status_penduduk,
                    'pekerjaan' => $row->pekerjaan,
                    'dusun' => $row->dusun,
                    'rt' => $row->rt,
                    'rw' => $row->rw,
                    'id_kades' => $row->id_kades,
                    'nama_ttd' => $row->nama_ttd,
                    'ttd' => $row->ttd,
                    'bidang_usaha' => $row->bidang_usaha ?? '-',
                    'pilihsurat' => 'Surat Keterangan Usaha',
                    'permohonan' => $row->permohonan,
                    'no_hp' => $row->no_hp,
                    'status' => $row->status,
                    'catatan_admin' => $row->catatan_admin,
                    'reviewed_at' => $row->reviewed_at,
                    'reviewed_by' => $row->reviewed_by,
                    'is_read' => $row->is_read,
                    'user_id' => $row->user_id,
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                    'verification_token' => $row->verification_token,
                ]);
            }

            $skdRows = DB::table('surat')->where('jenis_surat', 'skd')->orderBy('id')->get();
            foreach ($skdRows as $row) {
                DB::table('surat_domisili')->insert([
                    'nik' => $row->nik,
                    'no_surat' => $row->no_surat,
                    'no_kk' => $row->no_kk,
                    'nama' => $row->nama,
                    'jenis_kelamin' => $row->jenis_kelamin,
                    'tempat_lahir' => $row->tempat_lahir,
                    'tanggal_lahir' => $row->tanggal_lahir,
                    'status_penduduk' => $row->status_penduduk,
                    'pekerjaan' => $row->pekerjaan,
                    'dusun' => $row->dusun,
                    'rt' => $row->rt,
                    'rw' => $row->rw,
                    'id_kades' => $row->id_kades,
                    'nama_ttd' => $row->nama_ttd,
                    'ttd' => $row->ttd,
                    'pilihsurat' => 'Surat Keterangan Domisili',
                    'permohonan' => $row->permohonan,
                    'no_hp' => $row->no_hp,
                    'status' => $row->status,
                    'catatan_admin' => $row->catatan_admin,
                    'reviewed_at' => $row->reviewed_at,
                    'reviewed_by' => $row->reviewed_by,
                    'is_read' => $row->is_read,
                    'user_id' => $row->user_id,
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                    'verification_token' => $row->verification_token,
                ]);
            }

            DB::table('surat')->whereIn('jenis_surat', ['sku', 'skd'])->delete();
            DB::table('surat')->update(['pilihsurat' => 'Surat Keterangan Tidak Mampu']);

            Schema::table('surat', function (Blueprint $table) {
                $table->dropForeign('surat_reviewed_by_foreign');
                $table->dropIndex('surat_jenis_status_created_index');
                $table->dropIndex('surat_jenis_read_index');
                $table->dropIndex('surat_user_created_index');
                $table->dropColumn(['jenis_surat', 'bidang_usaha']);
            });
        }
    }
};
