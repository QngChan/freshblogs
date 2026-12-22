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
        Schema::table('comments', function (Blueprint $table) {
            $table->foreignId('quoted_comment_id')->nullable()->after('parent_id')->constrained('comments')->nullOnDelete();
            $table->string('gif_path')->nullable()->after('body');
            $table->string('giphy_id', 64)->nullable()->after('gif_path');
            $table->index(['post_id', 'parent_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            $table->dropForeign(['quoted_comment_id']);
            $table->dropIndex(['post_id', 'parent_id', 'created_at']);
            $table->dropColumn(['quoted_comment_id', 'gif_path', 'giphy_id']);
        });
    }
};
