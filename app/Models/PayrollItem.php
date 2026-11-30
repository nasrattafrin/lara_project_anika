<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PayrollItem extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id', 'payroll_run_id', 'employee_id', 'unit_id',
        'employee_code', 'employee_name', 'designation',
        'basic', 'allowance', 'overtime_hours', 'overtime_pay', 'bonus',
        'absent_days', 'unpaid_leave_days', 'absence_deduction',
        'other_deduction', 'other_deduction_note',
        'gross', 'total_deductions', 'net',
    ];

    public function run(): BelongsTo
    {
        return $this->belongsTo(PayrollRun::class, 'payroll_run_id');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class)->withTrashed();
    }
}