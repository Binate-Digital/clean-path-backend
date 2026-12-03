<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mutual_consents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('viewer_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('case_manager_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('resource_type', 40)->default('curriculum');
            $table->timestamp('student_approved_at')->nullable();
            $table->timestamp('case_manager_approved_at')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->string('notes', 500)->nullable();
            $table->timestamps();

            $table->unique(
                ['student_user_id', 'viewer_user_id', 'resource_type'],
                'mutual_consents_unique_pair_resource'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mutual_consents');
    }
};
