<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->string('professional_tax_state')->nullable()->after('join_date');
            $table->string('title')->nullable()->after('professional_tax_state');
            $table->decimal('annual_ctc', 15, 2)->nullable()->after('title');
            $table->string('pan')->nullable()->after('annual_ctc');
            $table->boolean('provident_fund')->nullable()->after('pan');
            $table->string('pf_uan')->nullable()->after('provident_fund');
            $table->string('esic_number')->nullable()->after('pf_uan');

            $table->decimal('taxable_salary_current_fy_outside', 15, 2)->nullable()->after('esic_number');
            $table->decimal('exemptions_current_fy', 15, 2)->nullable()->after('taxable_salary_current_fy_outside');
            $table->decimal('tds_deducted_current_fy', 15, 2)->nullable()->after('exemptions_current_fy');
            $table->decimal('past_taxable_salary', 15, 2)->nullable()->after('tds_deducted_current_fy');
            $table->decimal('past_tds', 15, 2)->nullable()->after('past_taxable_salary');

            $table->string('gender', 20)->nullable()->after('past_tds');
            $table->date('date_of_birth')->nullable()->after('gender');
            $table->string('bank_account_number')->nullable()->after('date_of_birth');
            $table->string('bank_ifsc_code', 50)->nullable()->after('bank_account_number');

            $table->index(['tenant_id', 'pan']);
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropIndex(['tenant_id', 'pan']);

            $table->dropColumn([
                'professional_tax_state',
                'title',
                'annual_ctc',
                'pan',
                'provident_fund',
                'pf_uan',
                'esic_number',
                'taxable_salary_current_fy_outside',
                'exemptions_current_fy',
                'tds_deducted_current_fy',
                'past_taxable_salary',
                'past_tds',
                'gender',
                'date_of_birth',
                'bank_account_number',
                'bank_ifsc_code',
            ]);
        });
    }
};
