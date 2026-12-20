<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (! Schema::hasColumn('users', 'nik')) {
                    $table->string('nik', 20)->nullable()->unique()->after('id');
                }
                if (! Schema::hasColumn('users', 'has_custom_password')) {
                    $table->boolean('has_custom_password')->default(false)->after('password');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (Schema::hasColumn('users', 'nik')) {
                    $table->dropUnique(['nik']);
                    $table->dropColumn('nik');
                }
                if (Schema::hasColumn('users', 'has_custom_password')) {
                    $table->dropColumn('has_custom_password');
                }
            });
        }
    }
};
