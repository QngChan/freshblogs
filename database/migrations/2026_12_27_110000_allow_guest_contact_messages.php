<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Misafirler de mesaj gönderebilsin: user_id boş kalabilir, ad ve e-posta ayrıca saklanır.
     */
    public function up(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->change();
        });

        Schema::table('contact_messages', function (Blueprint $table) {
            $table->string('guest_name', 120)->nullable()->after('user_id');
            $table->string('guest_email')->nullable()->after('guest_name');
        });
    }

    public function down(): void
    {
        DB::table('contact_messages')->whereNull('user_id')->delete();

        Schema::table('contact_messages', function (Blueprint $table) {
            $table->dropColumn(['guest_name', 'guest_email']);
        });

        Schema::table('contact_messages', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable(false)->change();
        });
    }
};
