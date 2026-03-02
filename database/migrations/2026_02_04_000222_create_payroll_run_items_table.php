<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payroll_run_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payroll_run_id')->constrained('payroll_runs')->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();

            $table->decimal('gross', 14, 2)->unsigned()->default(0);
            $table->decimal('deductions', 14, 2)->unsigned()->default(0);
            $table->decimal('net', 14, 2)->unsigned()->default(0);
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->unique(['payroll_run_id', 'employee_id']);
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('payroll_run_items');
    }
};
