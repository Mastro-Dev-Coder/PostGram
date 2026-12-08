<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stories', function (Blueprint $table) {
            $table->string('note', 160)->nullable()->after('caption');
            $table->boolean('close_friends_only')->default(false)->after('note');
            $table->string('music_title', 190)->nullable()->after('close_friends_only');
            $table->string('music_artist', 190)->nullable()->after('music_title');
            $table->string('music_recording_id', 64)->nullable()->after('music_artist');
            $table->string('music_artist_id', 64)->nullable()->after('music_recording_id');
        });

        Schema::create('story_close_friends', function (Blueprint $table) {
            $table->id();
            $table->foreignId('story_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();

            $table->unique(['story_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('story_close_friends');

        Schema::table('stories', function (Blueprint $table) {
            $table->dropColumn([
                'note',
                'close_friends_only',
                'music_title',
                'music_artist',
                'music_recording_id',
                'music_artist_id',
            ]);
        });
    }
};
