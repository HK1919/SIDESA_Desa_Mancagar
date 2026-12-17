<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('aparatur_desas', function (Blueprint $table) {
            if (Schema::hasColumn('aparatur_desas', 'gambar_struktur')) {
                $table->string('gambar_struktur')->nullable()->change();
            }
            if (! Schema::hasColumn('aparatur_desas', 'nama')) {
                $table->string('nama', 120)->nullable()->after('id');
            }
            if (! Schema::hasColumn('aparatur_desas', 'jabatan')) {
                $table->string('jabatan', 120)->nullable()->after('nama');
            }
            if (! Schema::hasColumn('aparatur_desas', 'posisi')) {
                $table->string('posisi', 40)->default('kasi')->after('jabatan');
            }
            if (! Schema::hasColumn('aparatur_desas', 'urutan')) {
                $table->unsignedInteger('urutan')->default(1)->after('posisi');
            }
            if (! Schema::hasColumn('aparatur_desas', 'foto')) {
                $table->string('foto')->nullable()->after('urutan');
            }
            if (! Schema::hasColumn('aparatur_desas', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('foto');
            }
        });
    }

    public function down(): void
    {
        Schema::table('aparatur_desas', function (Blueprint $table) {
            $cols = array_filter(
                ['nama', 'jabatan', 'posisi', 'urutan', 'foto', 'is_active'],
                fn ($col) => Schema::hasColumn('aparatur_desas', $col)
            );
            if (! empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
