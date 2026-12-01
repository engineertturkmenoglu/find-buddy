<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hobbies', function (Blueprint $table) {
            $table->string('category')->nullable()->after('slug');
        });

        Schema::table('activity_posts', function (Blueprint $table) {
            $table->string('custom_hobby_name', 120)->nullable()->after('hobby_id');
        });
    }

    public function down(): void
    {
        Schema::table('hobbies', function (Blueprint $table) {
            $table->dropColumn('category');
        });
        Schema::table('activity_posts', function (Blueprint $table) {
            $table->dropColumn('custom_hobby_name');
        });
    }
};
