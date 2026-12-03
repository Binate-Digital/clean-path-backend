<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('full_name', 160)->nullable()->after('name');
            $table->string('username', 80)->nullable()->unique()->after('email');
            $table->string('role', 30)->default('student')->after('password');
            $table->string('access_scope_label', 120)->nullable()->after('role');
            $table->string('phone', 30)->nullable()->after('access_scope_label');
            $table->boolean('is_active')->default(true)->after('phone');
            $table->unsignedInteger('token_version')->default(1)->after('is_active');
            $table->boolean('mfa_enabled')->default(false)->after('token_version');
            $table->text('mfa_secret_enc')->nullable()->after('mfa_enabled');
            $table->timestamp('last_login_at')->nullable()->after('mfa_secret_enc');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'full_name',
                'username',
                'role',
                'access_scope_label',
                'phone',
                'is_active',
                'token_version',
                'mfa_enabled',
                'mfa_secret_enc',
                'last_login_at',
            ]);
        });
    }
};
