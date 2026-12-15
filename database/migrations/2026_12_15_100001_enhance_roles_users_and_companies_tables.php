<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('roles', function (Blueprint $table) {
            $table->json('permissions')->nullable()->after('description');
            $table->boolean('is_system')->default(false)->after('permissions');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('status', 30)->default('active')->after('company_id');
            $table->string('phone', 20)->nullable()->after('email');
            $table->string('avatar_path')->nullable()->after('phone');
            $table->timestamp('last_login_at')->nullable()->after('remember_token');
            $table->index(['role_id', 'status']);
        });

        Schema::table('companies', function (Blueprint $table) {
            $table->boolean('is_suspended')->default(false)->after('verification_remarks');
            $table->index('verification_status');
        });
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropIndex(['verification_status']);
            $table->dropColumn('is_suspended');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role_id', 'status']);
            $table->dropColumn(['status', 'phone', 'avatar_path', 'last_login_at']);
        });

        Schema::table('roles', function (Blueprint $table) {
            $table->dropColumn(['permissions', 'is_system']);
        });
    }
};
