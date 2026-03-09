<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('contact_name', 255)->nullable()->after('customer_id');
            $table->string('contact_email', 255)->nullable()->after('contact_name');
            $table->decimal('conversion_rate', 15, 6)->nullable()->after('currency_code');
            $table->decimal('conversion_usd', 15, 2)->nullable()->after('conversion_rate');
            $table->json('outsourcing')->nullable()->after('meta');
            $table->foreignId('account_manager_id')->nullable()->after('outsourcing')->constrained('users')->nullOnDelete();
            $table->string('tool', 100)->nullable()->after('account_manager_id');
            $table->decimal('effort', 15, 2)->nullable()->after('tool');
            $table->decimal('yield', 15, 2)->nullable()->after('effort');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropForeign(['account_manager_id']);
            $table->dropColumn([
                'contact_name', 'contact_email', 'conversion_rate', 'conversion_usd',
                'outsourcing', 'account_manager_id', 'tool', 'effort', 'yield',
            ]);
        });
    }
};
