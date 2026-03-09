<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'customer_id',
        'contact_name',
        'contact_email',
        'code',
        'name',
        'description',
        'start_date',
        'end_date',
        'status',
        'currency_code',
        'conversion_rate',
        'conversion_usd',
        'budget_amount',
        'cost_amount',
        'meta',
        'outsourcing',
        'account_manager_id',
        'tool',
        'effort',
        'yield',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'budget_amount' => 'decimal:2',
        'cost_amount' => 'decimal:2',
        'conversion_rate' => 'decimal:6',
        'conversion_usd' => 'decimal:2',
        'effort' => 'decimal:2',
        'yield' => 'decimal:2',
        'meta' => 'array',
        'outsourcing' => 'array',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function accountManager()
    {
        return $this->belongsTo(User::class, 'account_manager_id');
    }

    public function assignedEmployees()
    {
        return $this->belongsToMany(Employee::class, 'project_employee')
            ->withPivot('role')
            ->withTimestamps();
    }

    public function attachments()
    {
        return $this->hasMany(ProjectAttachment::class);
    }

    public function tasks()
    {
        return $this->hasMany(ProjectTask::class);
    }

    public function milestones()
    {
        return $this->hasMany(ProjectMilestone::class);
    }

    public function timeLogs()
    {
        return $this->hasMany(ProjectTimeLog::class);
    }
}
