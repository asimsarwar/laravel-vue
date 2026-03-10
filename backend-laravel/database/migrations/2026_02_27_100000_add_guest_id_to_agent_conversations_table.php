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
        Schema::table('agent_conversations', function (Blueprint $table) {
            $table->string('guest_id')->nullable()->after('user_id')->index();
        });

        Schema::table('agent_conversation_messages', function (Blueprint $table) {
            $table->string('guest_id')->nullable()->after('user_id')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('agent_conversations', function (Blueprint $table) {
            $table->dropColumn('guest_id');
        });

        Schema::table('agent_conversation_messages', function (Blueprint $table) {
            $table->dropColumn('guest_id');
        });
    }
};
