<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'department_id',
        'user_id',
        'employee_code',
        'first_name',
        'last_name',
        'email',
        'phone',
        'job_title',
        'join_date',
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
        'status',
    ];

    protected $casts = [
        'join_date' => 'date',
        'annual_ctc' => 'decimal:2',
        'provident_fund' => 'boolean',
        'taxable_salary_current_fy_outside' => 'decimal:2',
        'exemptions_current_fy' => 'decimal:2',
        'tds_deducted_current_fy' => 'decimal:2',
        'past_taxable_salary' => 'decimal:2',
        'past_tds' => 'decimal:2',
        'date_of_birth' => 'date',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function projects()
    {
        return $this->belongsToMany(Project::class, 'project_employee')
            ->withPivot('role')
            ->withTimestamps();
    }
}
