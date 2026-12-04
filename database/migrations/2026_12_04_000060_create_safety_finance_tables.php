<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portal_alerts', function (Blueprint $table) {
            $table->id();
            $table->string('alert_type', 60);
            $table->foreignId('student_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('triggered_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('severity', 40)->default('staff');
            $table->string('message', 1000);
            $table->json('recipients')->nullable();
            $table->string('delivery_status', 40)->default('logged');
            $table->timestamp('dispatched_at')->nullable();
            $table->timestamps();
        });

        Schema::create('vendors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category', 80)->nullable();
            $table->string('ein', 80)->nullable();
            $table->string('payment_terms', 80)->nullable();
            $table->string('monthly_spend_label', 80)->nullable();
            $table->string('status', 40)->default('active');
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('purchase_proposals', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->unsignedInteger('amount_cents')->default(0);
            $table->string('funding_source', 120)->nullable();
            $table->string('vendor_name', 160)->nullable();
            $table->foreignId('vendor_id')->nullable()->constrained('vendors')->nullOnDelete();
            $table->string('urgency', 40)->default('standard');
            $table->text('justification')->nullable();
            $table->string('status', 40)->default('pending');
            $table->foreignId('submitted_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('reviewed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_proposals');
        Schema::dropIfExists('vendors');
        Schema::dropIfExists('portal_alerts');
    }
};
