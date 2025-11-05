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
        Schema::table('chats', function (Blueprint $table) {
            // Add columns if they don't exist
            if (!Schema::hasColumn('chats', 'sender_id')) {
                $table->unsignedBigInteger('sender_id')->after('id');
            }
            if (!Schema::hasColumn('chats', 'receiver_id')) {
                $table->unsignedBigInteger('receiver_id')->after('sender_id');
            }
            if (!Schema::hasColumn('chats', 'message')) {
                $table->text('message')->after('receiver_id');
            }
            if (!Schema::hasColumn('chats', 'seen')) {
                $table->boolean('seen')->default(false)->after('message');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('chats', function (Blueprint $table) {
            $table->dropColumn(['sender_id', 'receiver_id', 'message', 'seen']);
        });
    }
};