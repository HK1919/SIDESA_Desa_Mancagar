<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = ['surat', 'surat__keteranganusaha', 'surat_domisili'];

        foreach ($tables as $tableName) {
            if (! Schema::hasTable($tableName)) {
                continue;
            }

            // Expand ENUM to support 3 statuses: Pending, Approve, Cancel
            DB::statement("ALTER TABLE `{$tableName}` MODIFY `status` ENUM('Pending', 'Approve', 'Cancel') NOT NULL DEFAULT 'Pending'");

            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                if (! Schema::hasColumn($tableName, 'catatan_admin')) {
                    $table->text('catatan_admin')->nullable()->after('status');
                }
                if (! Schema::hasColumn($tableName, 'reviewed_at')) {
                    $table->timestamp('reviewed_at')->nullable()->after('catatan_admin');
                }
                if (! Schema::hasColumn($tableName, 'reviewed_by')) {
                    $table->unsignedBigInteger('reviewed_by')->nullable()->after('reviewed_at');
                }
            });
        }
    }

    public function down(): void
    {
        $tables = ['surat', 'surat__keteranganusaha', 'surat_domisili'];

        foreach ($tables as $tableName) {
            if (! Schema::hasTable($tableName)) {
                continue;
            }

            DB::table($tableName)->where('status', 'Pending')->update(['status' => 'Cancel']);
            DB::statement("ALTER TABLE `{$tableName}` MODIFY `status` ENUM('Approve', 'Cancel') NOT NULL DEFAULT 'Cancel'");

            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                foreach (['catatan_admin', 'reviewed_at', 'reviewed_by'] as $col) {
                    if (Schema::hasColumn($tableName, $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
