<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('hobby_id')->constrained()->cascadeOnDelete();
            $table->string('city');
            $table->date('play_date');
            $table->string('status')->default('open');
            $table->text('note')->nullable();
            $table->timestamps();

            $table->index(['city', 'play_date']);
            $table->index(['status', 'play_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_posts');
    }
};
