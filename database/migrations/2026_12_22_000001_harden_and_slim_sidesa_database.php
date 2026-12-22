<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // DB-1: Perbaiki baris orphan sebelum memasang foreign key constraint
        $adminId = DB::table('users')->where('level', 'admin')->orderBy('id')->value('id');

        if (Schema::hasTable('elearning_modules') && Schema::hasColumn('elearning_modules', 'user_id')) {
            DB::table('elearning_modules')
                ->whereNotNull('user_id')
                ->whereNotIn('user_id', DB::table('users')->select('id'))
                ->update(['user_id' => $adminId]);
        }

        if (Schema::hasTable('elearning_quiz_attempts') && Schema::hasColumn('elearning_quiz_attempts', 'user_id')) {
            DB::table('elearning_quiz_attempts')
                ->whereNotNull('user_id')
                ->whereNotIn('user_id', DB::table('users')->select('id'))
                ->update(['user_id' => null]);
        }

        if (Schema::hasTable('warga_registrations') && Schema::hasColumn('warga_registrations', 'reviewed_by')) {
            DB::table('warga_registrations')
                ->whereNotNull('reviewed_by')
                ->whereNotIn('reviewed_by', DB::table('users')->select('id'))
                ->update(['reviewed_by' => null]);
        }

        // DB-2: Hapus 3 kolom usang yang sudah tidak digunakan aplikasi
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'birthdate')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('birthdate');
            });
        }

        if (Schema::hasTable('aparatur_desas') && Schema::hasColumn('aparatur_desas', 'gambar_struktur')) {
            Schema::table('aparatur_desas', function (Blueprint $table) {
                $table->dropColumn('gambar_struktur');
            });
        }

        if (Schema::hasTable('warga_registrations') && Schema::hasColumn('warga_registrations', 'foto_ktp')) {
            Schema::table('warga_registrations', function (Blueprint $table) {
                $table->dropColumn('foto_ktp');
            });
        }

        // DB-3: Tambah indeks pencarian pada penduduk.no_kk dan chatbot_conversations.session_id
        if (Schema::hasTable('penduduk') && ! $this->hasIndex('penduduk', 'penduduk_no_kk_index')) {
            Schema::table('penduduk', function (Blueprint $table) {
                $table->index('no_kk', 'penduduk_no_kk_index');
            });
        }

        if (Schema::hasTable('chatbot_conversations') && ! $this->hasIndex('chatbot_conversations', 'chatbot_conversations_session_id_index')) {
            Schema::table('chatbot_conversations', function (Blueprint $table) {
                $table->index('session_id', 'chatbot_conversations_session_id_index');
            });
        }

        // DB-4: Pasang foreign key ON DELETE SET NULL agar relasi pengguna tetap terjaga
        if (Schema::hasTable('elearning_modules') && ! $this->hasForeignKey('elearning_modules', 'elearning_modules_user_id_foreign')) {
            Schema::table('elearning_modules', function (Blueprint $table) {
                $table->foreign('user_id', 'elearning_modules_user_id_foreign')
                    ->references('id')->on('users')->nullOnDelete();
            });
        }

        if (Schema::hasTable('elearning_quiz_attempts') && ! $this->hasForeignKey('elearning_quiz_attempts', 'elearning_quiz_attempts_user_id_foreign')) {
            Schema::table('elearning_quiz_attempts', function (Blueprint $table) {
                $table->foreign('user_id', 'elearning_quiz_attempts_user_id_foreign')
                    ->references('id')->on('users')->nullOnDelete();
            });
        }

        if (Schema::hasTable('warga_registrations') && ! $this->hasForeignKey('warga_registrations', 'warga_registrations_reviewed_by_foreign')) {
            Schema::table('warga_registrations', function (Blueprint $table) {
                $table->foreign('reviewed_by', 'warga_registrations_reviewed_by_foreign')
                    ->references('id')->on('users')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('warga_registrations') && $this->hasForeignKey('warga_registrations', 'warga_registrations_reviewed_by_foreign')) {
            Schema::table('warga_registrations', function (Blueprint $table) {
                $table->dropForeign('warga_registrations_reviewed_by_foreign');
            });
        }

        if (Schema::hasTable('elearning_quiz_attempts') && $this->hasForeignKey('elearning_quiz_attempts', 'elearning_quiz_attempts_user_id_foreign')) {
            Schema::table('elearning_quiz_attempts', function (Blueprint $table) {
                $table->dropForeign('elearning_quiz_attempts_user_id_foreign');
            });
        }

        if (Schema::hasTable('elearning_modules') && $this->hasForeignKey('elearning_modules', 'elearning_modules_user_id_foreign')) {
            Schema::table('elearning_modules', function (Blueprint $table) {
                $table->dropForeign('elearning_modules_user_id_foreign');
            });
        }

        if (Schema::hasTable('chatbot_conversations') && $this->hasIndex('chatbot_conversations', 'chatbot_conversations_session_id_index')) {
            Schema::table('chatbot_conversations', function (Blueprint $table) {
                $table->dropIndex('chatbot_conversations_session_id_index');
            });
        }

        if (Schema::hasTable('penduduk') && $this->hasIndex('penduduk', 'penduduk_no_kk_index')) {
            Schema::table('penduduk', function (Blueprint $table) {
                $table->dropIndex('penduduk_no_kk_index');
            });
        }

        if (Schema::hasTable('warga_registrations') && ! Schema::hasColumn('warga_registrations', 'foto_ktp')) {
            Schema::table('warga_registrations', function (Blueprint $table) {
                $table->string('foto_ktp')->nullable()->after('no_hp');
            });
        }

        if (Schema::hasTable('aparatur_desas') && ! Schema::hasColumn('aparatur_desas', 'gambar_struktur')) {
            Schema::table('aparatur_desas', function (Blueprint $table) {
                $table->string('gambar_struktur')->nullable()->after('is_active');
            });
        }

        if (Schema::hasTable('users') && ! Schema::hasColumn('users', 'birthdate')) {
            Schema::table('users', function (Blueprint $table) {
                $table->date('birthdate')->nullable();
            });
        }
    }

    private function hasIndex(string $table, string $indexName): bool
    {
        if (DB::getDriverName() !== 'mysql') {
            return false;
        }

        return DB::table('information_schema.statistics')
            ->where('table_schema', DB::getDatabaseName())
            ->where('table_name', $table)
            ->where('index_name', $indexName)
            ->exists();
    }

    private function hasForeignKey(string $table, string $constraintName): bool
    {
        if (DB::getDriverName() !== 'mysql') {
            return false;
        }

        return DB::table('information_schema.table_constraints')
            ->where('constraint_schema', DB::getDatabaseName())
            ->where('table_name', $table)
            ->where('constraint_name', $constraintName)
            ->where('constraint_type', 'FOREIGN KEY')
            ->exists();
    }
};
