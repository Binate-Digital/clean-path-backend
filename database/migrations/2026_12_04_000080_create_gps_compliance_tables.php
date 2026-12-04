<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedTinyInteger('safety_phase')->default(2)->after('last_login_at');
            $table->string('curfew_time', 10)->default('22:00')->after('safety_phase');
            $table->string('enrollment_status', 30)->default('active')->after('curfew_time');
            $table->timestamp('anonymized_at')->nullable()->after('enrollment_status');
        });

        Schema::create('geofence_destinations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('name');
            $table->string('category', 80)->nullable();
            $table->string('schedule_notes', 255)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->boolean('is_authorized')->default(true);
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('gps_checkins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->boolean('curfew_compliant')->default(true);
            $table->string('source', 40)->default('portal');
            $table->string('note', 255)->nullable();
            $table->timestamp('checked_in_at');
            $table->timestamps();

            $table->index(['user_id', 'checked_in_at']);
        });

        Schema::create('completion_certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('certificate_no', 40)->unique();
            $table->string('program_label', 160)->default('GSNL Curriculum Completion');
            $table->string('recipient_name', 160);
            $table->date('issued_on');
            $table->foreignId('issued_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 40)->default('issued');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('completion_certificates');
        Schema::dropIfExists('gps_checkins');
        Schema::dropIfExists('geofence_destinations');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['safety_phase', 'curfew_time', 'enrollment_status', 'anonymized_at']);
        });
    }
};
