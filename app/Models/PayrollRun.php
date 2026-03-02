<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;

class PayrollRun extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'payroll_structure_id',
        'run_code',
        'period_start',
        'period_end',
        'run_date',
        'currency_code',
        'gross_total',
        'deductions_total',
        'net_total',
        'status',
        'meta',
    ];

    protected $casts = [
        'period_start' => 'date',
        'period_end' => 'date',
        'run_date' => 'date',
        'gross_total' => 'decimal:2',
        'deductions_total' => 'decimal:2',
        'net_total' => 'decimal:2',
        'meta' => 'array',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function payrollStructure()
    {
        return $this->belongsTo(PayrollStructure::class);
    }

    public function items()
    {
        return $this->hasMany(PayrollRunItem::class);
    }
}
