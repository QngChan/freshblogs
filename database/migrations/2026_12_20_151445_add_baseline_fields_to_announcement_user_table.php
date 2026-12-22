<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('announcement_user', function (Blueprint $table) {
            $table->timestamp('header_dismissed_at')->nullable()->after('read_at');
            $table->timestamp('deleted_at')->nullable()->after('dismissed_at');
            $table->timestamps();
            $table->index(['user_id', 'deleted_at', 'read_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('announcement_user', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'deleted_at', 'read_at']);
            $table->dropColumn(['header_dismissed_at', 'deleted_at', 'created_at', 'updated_at']);
        });
    }
};
