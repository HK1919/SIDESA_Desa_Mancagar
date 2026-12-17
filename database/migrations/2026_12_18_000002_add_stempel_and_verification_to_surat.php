<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('kepala_desa') && ! Schema::hasColumn('kepala_desa', 'stempel')) {
            Schema::table('kepala_desa', function (Blueprint $table) {
                $table->string('stempel')->nullable()->after('ttd');
            });
        }

        foreach (['surat', 'surat__keteranganusaha', 'surat_domisili'] as $tableName) {
            if (Schema::hasTable($tableName) && ! Schema::hasColumn($tableName, 'verification_token')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->string('verification_token', 64)->nullable()->unique();
                });
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('kepala_desa') && Schema::hasColumn('kepala_desa', 'stempel')) {
            Schema::table('kepala_desa', function (Blueprint $table) {
                $table->dropColumn('stempel');
            });
        }

        foreach (['surat', 'surat__keteranganusaha', 'surat_domisili'] as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'verification_token')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropUnique([$tableName . '_verification_token_unique']);
                    $table->dropColumn('verification_token');
                });
            }
        }
    }
};
