<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payroll_runs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('payroll_structure_id')->nullable()->constrained('payroll_structures')->nullOnDelete();

            $table->string('run_code')->nullable();
            $table->date('period_start');
            $table->date('period_end');
            $table->date('run_date');
            $table->string('currency_code')->default('INR');
            $table->decimal('gross_total', 14, 2)->unsigned()->default(0);
            $table->decimal('deductions_total', 14, 2)->unsigned()->default(0);
            $table->decimal('net_total', 14, 2)->unsigned()->default(0);
            $table->string('status')->default('draft');
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->unique(['tenant_id', 'run_code']);
            $table->index(['tenant_id', 'run_date']);
            $table->index(['tenant_id', 'status']);
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('payroll_runs');
    }
};
