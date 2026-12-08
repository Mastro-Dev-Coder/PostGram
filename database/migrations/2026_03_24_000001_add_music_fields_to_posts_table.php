<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->string('music_title', 190)->nullable()->after('is_archived');
            $table->string('music_artist', 190)->nullable()->after('music_title');
            $table->string('music_recording_id', 64)->nullable()->after('music_artist');
            $table->string('music_artist_id', 64)->nullable()->after('music_recording_id');
            $table->string('music_preview_url', 2048)->nullable()->after('music_artist_id');
            $table->string('music_cover_url', 2048)->nullable()->after('music_preview_url');
            $table->unsignedInteger('music_start_ms')->default(0)->after('music_cover_url');
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn([
                'music_title',
                'music_artist',
                'music_recording_id',
                'music_artist_id',
                'music_preview_url',
                'music_cover_url',
                'music_start_ms',
            ]);
        });
    }
};
