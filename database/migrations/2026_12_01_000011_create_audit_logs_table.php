<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->timestamp('timestamp_utc')->useCurrent();
            $table->foreignId('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('actor_name', 160)->default('system');
            $table->string('actor_role', 50)->default('system');
            $table->string('category', 40);
            $table->string('action_performed', 255);
            $table->string('target_resource', 255)->nullable();
            $table->string('client_ip', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('status', 40)->default('Success');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
