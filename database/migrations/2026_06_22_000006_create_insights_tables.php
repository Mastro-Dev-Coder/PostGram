<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('post_insights', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained()->cascadeOnDelete();
            $table->integer('impressions')->default(0);
            $table->integer('reach')->default(0);
            $table->integer('profile_visits')->default(0);
            $table->integer('likes')->default(0);
            $table->integer('comments')->default(0);
            $table->integer('bookmarks')->default(0);
            $table->integer('shares')->default(0);
            $table->date('date');
            $table->timestamps();
            $table->unique(['post_id', 'date']);
        });

        Schema::create('profile_insights', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->integer('profile_visits')->default(0);
            $table->integer('post_impressions')->default(0);
            $table->integer('post_reach')->default(0);
            $table->integer('follower_count')->default(0);
            $table->integer('following_count')->default(0);
            $table->date('date');
            $table->timestamps();
            $table->unique(['user_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profile_insights');
        Schema::dropIfExists('post_insights');
    }
};
