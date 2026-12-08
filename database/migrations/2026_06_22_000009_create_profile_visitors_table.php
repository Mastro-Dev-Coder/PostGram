<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profile_visitors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('visitor_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('visited_at')->useCurrent();
            $table->index(['profile_id', 'visited_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profile_visitors');
    }
};
