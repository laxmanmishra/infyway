<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('tenant_id')->after('id')->nullable()->constrained('tenants');
            $table->string('locale', 5)->nullable()->after('remember_token');
            $table->string('timezone')->nullable()->after('locale');
            $table->boolean('mfa_enabled')->default(false)->after('timezone');
            $table->text('mfa_secret_encrypted')->nullable()->after('mfa_enabled');
            $table->timestamp('last_login_at')->nullable()->after('mfa_secret_encrypted');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('tenant_id');
            $table->dropColumn([
                'locale',
                'timezone',
                'mfa_enabled',
                'mfa_secret_encrypted',
                'last_login_at',
            ]);
        });
    }
};
