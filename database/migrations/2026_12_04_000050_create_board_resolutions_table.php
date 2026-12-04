<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('board_resolutions', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('title');
            $table->text('summary')->nullable();
            $table->string('status', 40)->default('open');
            $table->timestamp('opens_at')->nullable();
            $table->timestamp('closes_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('board_resolution_votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('board_resolution_id')->constrained('board_resolutions')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('vote', 20);
            $table->string('note', 500)->nullable();
            $table->timestamps();

            $table->unique(['board_resolution_id', 'user_id'], 'board_resolution_vote_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('board_resolution_votes');
        Schema::dropIfExists('board_resolutions');
    }
};
