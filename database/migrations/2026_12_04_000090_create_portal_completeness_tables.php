<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partner_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('uploaded_by_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('resident_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('partner_label', 160)->nullable();
            $table->string('title');
            $table->string('status', 40)->default('transmitted');
            $table->string('storage_path')->nullable();
            $table->string('original_filename')->nullable();
            $table->timestamps();
        });

        Schema::create('achievement_badges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('badge_key', 80);
            $table->string('badge_name', 160);
            $table->boolean('shared_to_feed')->default(false);
            $table->timestamp('earned_at')->nullable();
            $table->timestamp('shared_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'badge_key']);
        });

        Schema::create('coursework_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('course_title', 200);
            $table->string('course_key', 80)->nullable();
            $table->date('due_on')->nullable();
            $table->unsignedTinyInteger('progress_pct')->default(0);
            $table->string('status', 40)->default('assigned');
            $table->foreignId('assigned_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['user_id', 'due_on']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coursework_assignments');
        Schema::dropIfExists('achievement_badges');
        Schema::dropIfExists('partner_documents');
    }
};
