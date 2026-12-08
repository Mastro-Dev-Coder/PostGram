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
        Schema::table('stories', function (Blueprint $table) {
            $table->string('video')->nullable()->after('image');
            $table->enum('media_type', ['image', 'video', 'note'])->default('image')->after('video');
            $table->text('text_overlay')->nullable()->after('note_emoji');
            $table->string('effect')->nullable()->after('text_overlay');
            $table->json('stickers')->nullable()->after('effect');
            $table->json('draw_data')->nullable()->after('stickers');
            $table->json('mentions')->nullable()->after('draw_data');
            $table->boolean('volume_muted')->default(false)->after('mentions');
            $table->boolean('allow_replies')->default(true)->after('volume_muted');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stories', function (Blueprint $table) {
            $table->dropColumn([
                'video',
                'media_type',
                'text_overlay',
                'effect',
                'stickers',
                'draw_data',
                'mentions',
                'volume_muted',
                'allow_replies',
            ]);
        });
    }
};
