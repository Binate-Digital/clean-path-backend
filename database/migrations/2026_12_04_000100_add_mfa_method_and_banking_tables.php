<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('mfa_method', 20)->nullable()->after('mfa_enabled');
        });

        Schema::create('banking_link_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('provider', 40); // plaid|dwolla
            $table->string('external_id', 160)->nullable();
            $table->string('status', 40)->default('pending');
            $table->json('meta')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('banking_link_sessions');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('mfa_method');
        });
    }
};
