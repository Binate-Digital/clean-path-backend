<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->string('role', 50);
            $table->string('full_name');
            $table->date('date_of_birth')->nullable();
            $table->string('phone', 50);
            $table->string('email');
            $table->string('housing_situation', 100)->nullable();
            $table->string('sobriety_status')->nullable();
            $table->string('has_ged', 10)->nullable();
            $table->string('employment_status', 100)->nullable();
            $table->text('motivation')->nullable();
            $table->json('volunteer_types')->nullable();
            $table->string('availability')->nullable();
            $table->text('volunteer_background')->nullable();
            $table->string('position_interest')->nullable();
            $table->text('experience')->nullable();
            $table->string('professional_background')->nullable();
            $table->string('expertise', 100)->nullable();
            $table->text('board_experience')->nullable();
            $table->text('board_motivation')->nullable();
            $table->string('status', 50)->default('pending');
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
