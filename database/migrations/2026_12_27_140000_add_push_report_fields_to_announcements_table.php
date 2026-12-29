<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Push gönderim sonucunun yönetim panelinde görünmesi için.
     */
    public function up(): void
    {
        Schema::table('announcements', function (Blueprint $table) {
            $table->unsignedInteger('push_success_count')->default(0);
            $table->unsignedInteger('push_failure_count')->default(0);
            $table->string('push_error', 500)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('announcements', function (Blueprint $table) {
            $table->dropColumn(['push_success_count', 'push_failure_count', 'push_error']);
        });
    }
};
