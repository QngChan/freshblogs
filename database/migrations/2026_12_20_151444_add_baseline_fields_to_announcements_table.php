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
        Schema::table('announcements', function (Blueprint $table) {
            $table->string('audience_role')->default('user')->after('type')->index();
            $table->string('display_location', 20)->default('inbox')->after('audience_role')->index();
            $table->timestamp('starts_at')->nullable()->after('published_at')->index();
            $table->timestamp('ends_at')->nullable()->after('starts_at')->index();
            $table->string('action_url', 2048)->nullable()->after('body');
            $table->string('action_text', 80)->nullable()->after('action_url');
            $table->boolean('push_enabled')->default(false)->after('ends_at');
            $table->timestamp('push_sent_at')->nullable()->after('push_enabled')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('announcements', function (Blueprint $table) {
            $table->dropColumn([
                'audience_role', 'display_location', 'starts_at', 'ends_at',
                'action_url', 'action_text', 'push_enabled', 'push_sent_at',
            ]);
        });
    }
};
