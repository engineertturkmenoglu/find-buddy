<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('buddy_requests', function (Blueprint $table) {
            $table->foreignId('activity_post_id')
                ->nullable()
                ->after('hobby_id')
                ->constrained('activity_posts')
                ->nullOnDelete();

            $table->unique(['activity_post_id', 'sender_id']);
        });
    }

    public function down(): void
    {
        Schema::table('buddy_requests', function (Blueprint $table) {
            $table->dropUnique(['activity_post_id', 'sender_id']);
            $table->dropConstrainedForeignId('activity_post_id');
        });
    }
};
