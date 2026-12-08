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
        Schema::table('posts', function (Blueprint $table) {
            if (!Schema::hasColumn('posts', 'video_thumbnail')) {
                $table->string('video_thumbnail')->nullable()->after('video_duration');
            }
        });

        Schema::table('stories', function (Blueprint $table) {
            if (!Schema::hasColumn('stories', 'video_duration')) {
                $table->integer('video_duration')->nullable()->after('video');
            }
            if (!Schema::hasColumn('stories', 'video_thumbnail')) {
                $table->string('video_thumbnail')->nullable()->after('video_duration');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            if (Schema::hasColumn('posts', 'video_thumbnail')) {
                $table->dropColumn('video_thumbnail');
            }
        });

        Schema::table('stories', function (Blueprint $table) {
            $dropColumns = [];
            if (Schema::hasColumn('stories', 'video_thumbnail')) {
                $dropColumns[] = 'video_thumbnail';
            }
            if (Schema::hasColumn('stories', 'video_duration')) {
                $dropColumns[] = 'video_duration';
            }
            if (!empty($dropColumns)) {
                $table->dropColumn($dropColumns);
            }
        });
    }
};
