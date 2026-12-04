<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('harm_keywords', function (Blueprint $table) {
            $table->id();
            $table->string('term', 120)->unique();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('journal_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('mode', 40)->default('free');
            $table->string('course_key', 80)->nullable();
            $table->text('body_enc');
            $table->boolean('harm_flagged')->default(false);
            $table->json('matched_keywords')->nullable();
            $table->unsignedSmallInteger('prayer_minutes')->default(3);
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index(['harm_flagged', 'created_at']);
        });

        Schema::create('course_journal_digests', function (Blueprint $table) {
            $table->id();
            $table->string('course_key', 80);
            $table->string('course_label', 160)->nullable();
            $table->foreignId('generated_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedInteger('entry_count')->default(0);
            $table->unsignedInteger('flagged_count')->default(0);
            $table->text('summary');
            $table->timestamps();
        });

        Schema::create('family_support_contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resident_user_id')->constrained('users')->cascadeOnDelete();
            $table->string('first_name', 80);
            $table->string('last_name', 80);
            $table->string('role_label', 80)->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('schedule_notes', 255)->nullable();
            $table->text('notes')->nullable();
            $table->date('next_appointment_at')->nullable();
            $table->string('next_appointment_purpose', 160)->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('employment_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('employer', 160);
            $table->string('role_title', 160)->nullable();
            $table->date('applied_on')->nullable();
            $table->string('status', 80)->default('Applied (Pending)');
            $table->string('contact_notes', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employment_applications');
        Schema::dropIfExists('family_support_contacts');
        Schema::dropIfExists('course_journal_digests');
        Schema::dropIfExists('journal_entries');
        Schema::dropIfExists('harm_keywords');
    }
};
