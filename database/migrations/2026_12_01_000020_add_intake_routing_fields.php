<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->string('routed_to_email', 255)->nullable()->after('subject');
        });

        Schema::table('donations', function (Blueprint $table) {
            $table->string('external_txn_id', 120)->nullable()->unique()->after('receipt_number');
            $table->string('currency', 10)->default('USD')->after('amount');
        });
    }

    public function down(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->dropColumn('routed_to_email');
        });

        Schema::table('donations', function (Blueprint $table) {
            $table->dropUnique(['external_txn_id']);
            $table->dropColumn(['external_txn_id', 'currency']);
        });
    }
};
