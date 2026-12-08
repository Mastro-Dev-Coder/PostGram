<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('note', 160);
            $table->string('note_background')->nullable();
            $table->string('note_emoji', 32)->nullable();
            $table->string('music_title', 190)->nullable();
            $table->string('music_artist', 190)->nullable();
            $table->string('music_recording_id', 64)->nullable();
            $table->string('music_artist_id', 64)->nullable();
            $table->string('music_preview_url', 2048)->nullable();
            $table->unsignedInteger('music_start_ms')->default(0);
            $table->timestamp('expires_at')->index();
            $table->timestamps();

            $table->index(['user_id', 'expires_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notes');
    }
};
