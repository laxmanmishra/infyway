<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollRunItem extends Model
{
    protected $fillable = [
        'payroll_run_id',
        'employee_id',
        'gross',
        'deductions',
        'net',
        'meta',
    ];

    protected $casts = [
        'gross' => 'decimal:2',
        'deductions' => 'decimal:2',
        'net' => 'decimal:2',
        'meta' => 'array',
    ];

    public function payrollRun()
    {
        return $this->belongsTo(PayrollRun::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
