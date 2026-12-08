<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stories', function (Blueprint $table) {
            $table->string('music_preview_url')->nullable()->after('music_artist_id');
            $table->unsignedInteger('music_start_ms')->default(0)->after('music_preview_url');
        });
    }

    public function down(): void
    {
        Schema::table('stories', function (Blueprint $table) {
            $table->dropColumn(['music_preview_url', 'music_start_ms']);
        });
    }
};
