<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stories', function (Blueprint $table) {
            $table->boolean('is_template')->default(false)->after('mentions');
            $table->text('template_prompt')->nullable()->after('is_template');
            $table->json('locked_elements')->nullable()->after('template_prompt');
            $table->boolean('is_remix')->default(false)->after('locked_elements');
            $table->unsignedBigInteger('template_id')->nullable()->after('is_remix');
            $table->foreign('template_id')->references('id')->on('stories')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('stories', function (Blueprint $table) {
            $table->dropForeign(['template_id']);
            $table->dropColumn(['is_template', 'template_prompt', 'locked_elements', 'is_remix', 'template_id']);
        });
    }
};
