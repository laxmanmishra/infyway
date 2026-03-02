<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_time_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->foreignId('task_id')->nullable()->constrained('project_tasks')->nullOnDelete();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();

            $table->date('work_date');
            $table->decimal('hours', 8, 2)->default(0);
            $table->boolean('is_billable')->default(false);
            $table->decimal('bill_rate', 15, 2)->nullable();
            $table->string('notes')->nullable();

            $table->timestamps();

            $table->index(['tenant_id', 'project_id']);
            $table->index(['tenant_id', 'employee_id']);
            $table->index(['tenant_id', 'work_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_time_logs');
    }
};
