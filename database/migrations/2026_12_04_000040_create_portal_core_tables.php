<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('curriculum_lesson_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('study_id');
            $table->string('lesson_key', 80);
            $table->string('status', 30)->default('not_started');
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'study_id', 'lesson_key'], 'curriculum_progress_unique');
        });

        Schema::create('portal_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('category', 60);
            $table->string('title');
            $table->string('storage_path');
            $table->string('original_filename');
            $table->string('mime', 120)->nullable();
            $table->unsignedBigInteger('size_bytes')->default(0);
            $table->string('status', 40)->default('pending_review');
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('student_budget_snapshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('income', 10, 2)->default(0);
            $table->decimal('program_fee', 10, 2)->default(0);
            $table->decimal('car', 10, 2)->default(0);
            $table->decimal('insurance', 10, 2)->default(0);
            $table->decimal('child_support', 10, 2)->default(0);
            $table->decimal('debt', 10, 2)->default(0);
            $table->decimal('misc', 10, 2)->default(0);
            $table->json('custom_lines')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            $table->unique('user_id');
        });

        Schema::create('budget_ledger_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('occurred_at');
            $table->string('entry_type', 40);
            $table->string('description');
            $table->integer('amount_cents');
            $table->integer('balance_after_cents')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
        });

        Schema::create('board_meetings', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->timestamp('scheduled_at');
            $table->text('agenda')->nullable();
            $table->string('video_provider', 40)->default('agora_stub');
            $table->string('join_url')->nullable();
            $table->string('agora_channel', 120)->nullable();
            $table->string('agora_app_id_hint', 80)->nullable();
            $table->string('packet_path')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('board_meetings');
        Schema::dropIfExists('budget_ledger_entries');
        Schema::dropIfExists('student_budget_snapshots');
        Schema::dropIfExists('portal_documents');
        Schema::dropIfExists('curriculum_lesson_progress');
    }
};
