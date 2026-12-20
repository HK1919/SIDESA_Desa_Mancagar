<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('email_notifications');
        Schema::dropIfExists('users_surat');
        Schema::dropIfExists('userss');
    }

    public function down(): void
    {
        // Legacy unused tables are intentionally not recreated on rollback.
    }
};
