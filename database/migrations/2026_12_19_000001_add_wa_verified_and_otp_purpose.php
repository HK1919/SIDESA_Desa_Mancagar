<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('users') && ! Schema::hasColumn('users', 'wa_verified_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->timestamp('wa_verified_at')->nullable()->after('no_hp');
            });
        }

        if (Schema::hasTable('warga_password_otps') && ! Schema::hasColumn('warga_password_otps', 'purpose')) {
            Schema::table('warga_password_otps', function (Blueprint $table) {
                $table->string('purpose', 30)->default('reset_password')->after('no_hp')->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'wa_verified_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('wa_verified_at');
            });
        }

        if (Schema::hasTable('warga_password_otps') && Schema::hasColumn('warga_password_otps', 'purpose')) {
            Schema::table('warga_password_otps', function (Blueprint $table) {
                $table->dropIndex(['purpose']);
                $table->dropColumn('purpose');
            });
        }
    }
};
