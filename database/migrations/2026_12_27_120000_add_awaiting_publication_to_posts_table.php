<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Zamanlanan yazıları işaretler; zamanlayıcı yayın saati gelince bildirim gönderir.
     */
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->boolean('awaiting_publication')->default(false)->index();
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropIndex(['awaiting_publication']);
            $table->dropColumn('awaiting_publication');
        });
    }
};
